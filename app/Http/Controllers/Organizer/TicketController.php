<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TicketType;
use App\Models\Ticket;
use App\Models\Order;
use App\Http\Requests\StoreTicketTypeRequest;
use App\Http\Requests\UpdateTicketTypeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketController extends Controller
{
    public function manage(Request $request)
    {
        $query = Event::with(['ticketTypes', 'tickets'])
            ->where('organizer_id', Auth::id());

        if ($request->filled('event_id')) {
            $query->where('id', $request->event_id);
        }

        $events = $query->get();
        $allEvents = Event::where('organizer_id', Auth::id())->get();

        return view('organizer.tickets.manage', compact('events', 'allEvents'));
    }

    public function createTicketType(Event $event)
    {
        $this->authorize('update', $event);

        return view('organizer.tickets.create-type', compact('event'));
    }

    public function storeTicketType(StoreTicketTypeRequest $request, Event $event)
    {
        $this->authorize('update', $event);

        $ticketType = $event->ticketTypes()->create($request->validated());

        return redirect()->route('organizer.tickets.manage', ['event_id' => $event->id])
            ->with('success', 'Type de billet créé avec succès!');
    }

    public function editTicketType(TicketType $ticketType)
    {
        $this->authorize('update', $ticketType->event);

        return view('organizer.tickets.edit-type', compact('ticketType'));
    }

    public function updateTicketType(UpdateTicketTypeRequest $request, TicketType $ticketType)
    {
        $this->authorize('update', $ticketType->event);

        $ticketType->update($request->validated());

        return redirect()->route('organizer.tickets.manage', ['event_id' => $ticketType->event_id])
            ->with('success', 'Type de billet mis à jour avec succès!');
    }

    public function destroyTicketType(TicketType $ticketType)
    {
        $this->authorize('update', $ticketType->event);

        if ($ticketType->quantity_sold > 0) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer un type de billet déjà vendu.');
        }

        $ticketType->delete();

        return redirect()->back()
            ->with('success', 'Type de billet supprimé avec succès!');
    }

    public function scanTicket(Request $request)
    {
        $ticketNumber = $request->input('ticket_number');

        $ticket = Ticket::with(['event', 'user', 'ticketType'])
            ->where('ticket_number', $ticketNumber)
            ->whereHas('event', function($query) {
                $query->where('organizer_id', Auth::id());
            })
            ->first();

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Billet non trouvé ou non autorisé.'
            ]);
        }

        if ($ticket->status !== 'valid') {
            return response()->json([
                'success' => false,
                'message' => 'Billet invalide: ' . $ticket->status
            ]);
        }

        if ($ticket->checked_in_at) {
            return response()->json([
                'success' => false,
                'message' => 'Billet déjà utilisé le ' . $ticket->checked_in_at->format('d/m/Y H:i')
            ]);
        }

        // Marquer le billet comme utilisé
        $ticket->update([
            'status' => 'used',
            'checked_in_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Billet validé avec succès!',
            'ticket' => [
                'holder_name' => $ticket->holder_name,
                'event_title' => $ticket->event->title,
                'ticket_type' => $ticket->ticketType->name
            ]
        ]);
    }

    public function generateQR(Ticket $ticket)
    {
        $this->authorize('view', $ticket->event);

        $qrCode = QrCode::format('png')
            ->size(300)
            ->generate($ticket->ticket_number);

        return response($qrCode)
            ->header('Content-Type', 'image/png');
    }

    public function downloadTicket(Ticket $ticket)
    {
        $this->authorize('view', $ticket->event);

        $pdf = Pdf::loadView('organizer.tickets.pdf', compact('ticket'));

        return $pdf->download('ticket-' . $ticket->ticket_number . '.pdf');
    }

    public function bulkAction(Request $request)
    {
        $action = $request->input('action');
        $ticketIds = $request->input('ticket_ids', []);

        $tickets = Ticket::whereIn('id', $ticketIds)
            ->whereHas('event', function($query) {
                $query->where('organizer_id', Auth::id());
            })
            ->get();

        switch ($action) {
            case 'cancel':
                $tickets->each(function($ticket) {
                    if ($ticket->status === 'valid') {
                        $ticket->update(['status' => 'cancelled']);
                    }
                });
                $message = 'Billets annulés avec succès!';
                break;

            case 'reactivate':
                $tickets->each(function($ticket) {
                    if ($ticket->status === 'cancelled') {
                        $ticket->update(['status' => 'valid']);
                    }
                });
                $message = 'Billets réactivés avec succès!';
                break;

            default:
                return redirect()->back()->with('error', 'Action non reconnue.');
        }

        return redirect()->back()->with('success', $message);
    }
}
