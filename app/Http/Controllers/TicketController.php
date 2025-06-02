<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Afficher les billets de l'utilisateur
     */
    public function index()
    {
        $tickets = Ticket::where('user_id', Auth::id())
            ->with(['event', 'ticketType', 'order'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Afficher un billet spécifique
     */
    public function show(Ticket $ticket)
    {
        // Vérifier que l'utilisateur est propriétaire du billet
        if ($ticket->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à voir ce billet.');
        }

        return view('tickets.show', compact('ticket'));
    }

    /**
     * Vérifier un billet via QR code
     */
    public function verify(Request $request)
    {
        $qrCode = $request->input('qr_code') ?? $request->route('qr_code');

        $ticket = Ticket::where('qr_code', $qrCode)->first();

        if (!$ticket) {
            return response()->json([
                'success' => false,
                'message' => 'Billet non trouvé'
            ], 404);
        }

        $data = [
            'success' => true,
            'ticket' => $ticket->load(['event', 'ticketType', 'user']),
            'can_check_in' => $ticket->canBeUsed()
        ];

        if ($request->expectsJson()) {
            return response()->json($data);
        }

        return view('tickets.verify', $data);
    }

    /**
     * Check-in d'un billet
     */
    public function checkIn(Request $request, Ticket $ticket)
    {
        // Vérifier les permissions (organisateur ou admin)
        if (!Auth::user()->can('check-in-tickets', $ticket->event)) {
            abort(403, 'Vous n\'êtes pas autorisé à enregistrer des participants pour cet événement.');
        }

        if ($ticket->checkIn()) {
            $message = 'Billet enregistré avec succès!';
            $success = true;
        } else {
            $message = 'Impossible d\'enregistrer ce billet. Statut: ' . $ticket->status;
            $success = false;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => $success,
                'message' => $message,
                'ticket' => $ticket->fresh()
            ]);
        }

        return back()->with($success ? 'success' : 'error', $message);
    }

    /**
     * Télécharger un billet en PDF
     */
    public function download(Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à télécharger ce billet.');
        }

        // Générer le PDF du billet
        // Vous pouvez utiliser une bibliothèque comme dompdf ou tcpdf
        // return PDF::loadView('tickets.pdf', compact('ticket'))->download('billet-' . $ticket->ticket_number . '.pdf');

        return response()->download(storage_path('app/tickets/' . $ticket->ticket_number . '.pdf'));
    }
}
