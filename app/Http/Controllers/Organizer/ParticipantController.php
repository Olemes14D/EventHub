<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['user', 'event', 'ticketType', 'order'])
            ->whereHas('event', function($q) {
                $q->where('organizer_id', Auth::id());
            });

        // Filtres
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('holder_name', 'like', '%' . $search . '%')
                  ->orWhere('holder_email', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('first_name', 'like', '%' . $search . '%')
                               ->orWhere('last_name', 'like', '%' . $search . '%')
                               ->orWhere('email', 'like', '%' . $search . '%');
                  });
            });
        }

        $participants = $query->orderBy('created_at', 'desc')->paginate(20);
        $events = Event::where('organizer_id', Auth::id())->get();

        // Statistiques
        $stats = [
            'total_participants' => Ticket::whereHas('event', function($q) {
                $q->where('organizer_id', Auth::id());
            })->distinct('user_id')->count(),

            'total_tickets' => Ticket::whereHas('event', function($q) {
                $q->where('organizer_id', Auth::id());
            })->count(),

            'checked_in' => Ticket::whereHas('event', function($q) {
                $q->where('organizer_id', Auth::id());
            })->whereNotNull('checked_in_at')->count(),

            'pending_checkin' => Ticket::whereHas('event', function($q) {
                $q->where('organizer_id', Auth::id());
            })->where('status', 'valid')->whereNull('checked_in_at')->count()
        ];

        return view('organizer.participants.index', compact('participants', 'events', 'stats'));
    }

    public function show(User $participant, Request $request)
    {
        $eventId = $request->get('event_id');

        // Vérifier que l'organisateur a accès à ce participant
        $hasAccess = Ticket::whereHas('event', function($q) {
                $q->where('organizer_id', Auth::id());
            })
            ->where('user_id', $participant->id)
            ->when($eventId, function($q) use ($eventId) {
                $q->where('event_id', $eventId);
            })
            ->exists();

        if (!$hasAccess) {
            abort(403, 'Accès non autorisé à ce participant.');
        }

        // Récupérer les informations du participant
        $tickets = Ticket::with(['event', 'ticketType', 'order'])
            ->whereHas('event', function($q) {
                $q->where('organizer_id', Auth::id());
            })
            ->where('user_id', $participant->id)
            ->when($eventId, function($q) use ($eventId) {
                $q->where('event_id', $eventId);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $orders = Order::with(['event'])
            ->whereHas('event', function($q) {
                $q->where('organizer_id', Auth::id());
            })
            ->where('user_id', $participant->id)
            ->when($eventId, function($q) use ($eventId) {
                $q->where('event_id', $eventId);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('organizer.participants.show', compact('participant', 'tickets', 'orders'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'participant_ids' => 'required|array',
            'participant_ids.*' => 'exists:users,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'event_id' => 'nullable|exists:events,id'
        ]);

        $participants = User::whereIn('id', $request->participant_ids)->get();
        $organizer = Auth::user();
        $event = $request->event_id ? Event::find($request->event_id) : null;

        foreach ($participants as $participant) {
            // Vérifier que l'organisateur a accès à ce participant
            $hasAccess = Ticket::whereHas('event', function($q) {
                    $q->where('organizer_id', Auth::id());
                })
                ->where('user_id', $participant->id)
                ->exists();

            if ($hasAccess) {
                // Créer le message
                $participant->messagesReceived()->create([
                    'sender_id' => $organizer->id,
                    'event_id' => $event?->id,
                    'subject' => $request->subject,
                    'content' => $request->message,
                    'message_type' => 'event_inquiry'
                ]);

                // Envoyer l'email
                Mail::to($participant->email)->send(new \App\Mail\ParticipantMessage(
                    $organizer,
                    $participant,
                    $request->subject,
                    $request->message,
                    $event
                ));
            }
        }

        return redirect()->back()
            ->with('success', 'Messages envoyés avec succès à ' . count($participants) . ' participant(s)!');
    }

    public function export(Request $request)
    {
        $query = Ticket::with(['user', 'event', 'ticketType'])
            ->whereHas('event', function($q) {
                $q->where('organizer_id', Auth::id());
            });

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        $participants = $query->get();

        $csvData = [];
        $csvData[] = [
            'Nom',
            'Email',
            'Téléphone',
            'Événement',
            'Type de billet',
            'Prix payé',
            'Statut',
            'Date d\'achat',
            'Check-in'
        ];

        foreach ($participants as $ticket) {
            $csvData[] = [
                $ticket->holder_name,
                $ticket->holder_email,
                $ticket->user->phone ?? '',
                $ticket->event->title,
                $ticket->ticketType->name,
                $ticket->price_paid . ' EUR',
                $ticket->status,
                $ticket->created_at->format('d/m/Y H:i'),
                $ticket->checked_in_at ? $ticket->checked_in_at->format('d/m/Y H:i') : 'Non'
            ];
        }

        $filename = 'participants-' . date('Y-m-d') . '.csv';

        $handle = fopen('php://output', 'w');
        ob_start();

        foreach ($csvData as $row) {
            fputcsv($handle, $row, ';');
        }

        fclose($handle);
        $csvContent = ob_get_clean();

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function bulkCheckIn(Request $request)
    {
        $ticketIds = $request->input('ticket_ids', []);

        $tickets = Ticket::whereIn('id', $ticketIds)
            ->whereHas('event', function($query) {
                $query->where('organizer_id', Auth::id());
            })
            ->where('status', 'valid')
            ->whereNull('checked_in_at')
            ->get();

        $checkedCount = 0;
        foreach ($tickets as $ticket) {
            $ticket->update([
                'status' => 'used',
                'checked_in_at' => now()
            ]);
            $checkedCount++;
        }

        return redirect()->back()
            ->with('success', $checkedCount . ' participant(s) enregistré(s) avec succès!');
    }
}
