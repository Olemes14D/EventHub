<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    /**
     * Afficher la liste des messages
     */
    public function index(Request $request)
    {
        $organizerId = Auth::id();

        // Récupérer les messages envoyés et reçus
        $messages = Message::where(function($query) use ($organizerId) {
            $query->where('sender_id', $organizerId)
                  ->orWhere('recipient_id', $organizerId);
        })
        ->with(['sender', 'recipient', 'event'])
        ->orderBy('created_at', 'desc')
        ->paginate(20);

        // Marquer les messages reçus comme lus
        Message::where('recipient_id', $organizerId)
               ->where('is_read', false)
               ->update(['is_read' => true]);

        // Statistiques des messages
        $messageStats = [
            'total_sent' => Message::where('sender_id', $organizerId)->count(),
            'total_received' => Message::where('recipient_id', $organizerId)->count(),
            'unread_count' => Message::where('recipient_id', $organizerId)
                                   ->where('is_read', false)
                                   ->count(),
            'event_inquiries' => Message::where('recipient_id', $organizerId)
                                      ->where('message_type', 'event_inquiry')
                                      ->count()
        ];

        return view('organizer.messages.index', compact('messages', 'messageStats'));
    }

    /**
     * Afficher le formulaire de création d'un nouveau message
     */
    public function create(Request $request)
    {
        $organizerId = Auth::id();

        // Récupérer les événements de l'organisateur
        $events = Event::where('organizer_id', $organizerId)
                      ->where('status', '!=', 'cancelled')
                      ->select('id', 'title')
                      ->get();

        // Si un événement est spécifié, récupérer les participants
        $participants = collect();
        if ($request->has('event_id')) {
            $eventId = $request->event_id;
            $participants = User::whereHas('tickets', function($query) use ($eventId) {
                $query->where('event_id', $eventId)
                      ->where('status', 'valid');
            })
            ->select('id', 'first_name', 'last_name', 'email')
            ->distinct()
            ->get();
        }

        return view('organizer.messages.create', compact('events', 'participants'));
    }

    /**
     * Enregistrer un nouveau message
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'recipient_id' => 'required|exists:users,id',
            'event_id' => 'nullable|exists:events,id',
            'subject' => 'required|string|max:255',
            'content' => 'required|string|max:5000',
            'message_type' => 'required|in:direct,event_inquiry,support'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        try {
            $message = Message::create([
                'sender_id' => Auth::id(),
                'recipient_id' => $request->recipient_id,
                'event_id' => $request->event_id,
                'subject' => $request->subject,
                'content' => $request->content,
                'message_type' => $request->message_type,
                'is_read' => false
            ]);

            // Créer une notification pour le destinataire
            $recipient = User::find($request->recipient_id);
            $recipient->notifications()->create([
                'type' => 'message_received',
                'title' => 'Nouveau message',
                'message' => 'Vous avez reçu un nouveau message de ' . Auth::user()->first_name . ' ' . Auth::user()->last_name,
                'data' => json_encode([
                    'message_id' => $message->id,
                    'sender_name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
                    'subject' => $request->subject
                ]),
                'is_read' => false
            ]);

            return redirect()->route('organizer.messages.index')
                           ->with('success', 'Message envoyé avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Erreur lors de l\'envoi du message.')
                           ->withInput();
        }
    }

    /**
     * Afficher un message spécifique
     */
    public function show($id)
    {
        $organizerId = Auth::id();

        $message = Message::where(function($query) use ($organizerId) {
            $query->where('sender_id', $organizerId)
                  ->orWhere('recipient_id', $organizerId);
        })
        ->with(['sender', 'recipient', 'event'])
        ->findOrFail($id);

        // Marquer comme lu si c'est le destinataire qui ouvre
        if ($message->recipient_id == $organizerId && !$message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('organizer.messages.show', compact('message'));
    }

    /**
     * Envoyer un message groupé aux participants d'un événement
     */
    public function broadcastToEvent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'subject' => 'required|string|max:255',
            'content' => 'required|string|max:5000'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $organizerId = Auth::id();
        $eventId = $request->event_id;

        // Vérifier que l'organisateur possède cet événement
        $event = Event::where('id', $eventId)
                     ->where('organizer_id', $organizerId)
                     ->firstOrFail();

        try {
            // Récupérer tous les participants de l'événement
            $participants = User::whereHas('tickets', function($query) use ($eventId) {
                $query->where('event_id', $eventId)
                      ->where('status', 'valid');
            })->distinct()->get();

            $messagesData = [];
            $notificationsData = [];
            $currentTime = now();

            foreach ($participants as $participant) {
                $messagesData[] = [
                    'sender_id' => $organizerId,
                    'recipient_id' => $participant->id,
                    'event_id' => $eventId,
                    'subject' => $request->subject,
                    'content' => $request->content,
                    'message_type' => 'direct',
                    'is_read' => false,
                    'created_at' => $currentTime,
                    'updated_at' => $currentTime
                ];

                $notificationsData[] = [
                    'user_id' => $participant->id,
                    'type' => 'event_message',
                    'title' => 'Message de l\'organisateur',
                    'message' => 'Nouveau message concernant l\'événement : ' . $event->title,
                    'data' => json_encode([
                        'event_id' => $eventId,
                        'event_title' => $event->title,
                        'sender_name' => Auth::user()->first_name . ' ' . Auth::user()->last_name,
                        'subject' => $request->subject
                    ]),
                    'is_read' => false,
                    'created_at' => $currentTime
                ];
            }

            // Insertion en lot pour optimiser les performances
            DB::transaction(function() use ($messagesData, $notificationsData) {
                Message::insert($messagesData);
                DB::table('notifications')->insert($notificationsData);
            });

            return response()->json([
                'success' => true,
                'message' => 'Message envoyé à ' . count($participants) . ' participants.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'envoi du message groupé.'
            ], 500);
        }
    }

    /**
     * Récupérer les participants d'un événement (AJAX)
     */
    public function getEventParticipants($eventId)
    {
        $organizerId = Auth::id();

        // Vérifier que l'organisateur possède cet événement
        $event = Event::where('id', $eventId)
                     ->where('organizer_id', $organizerId)
                     ->first();

        if (!$event) {
            return response()->json(['error' => 'Événement non trouvé'], 404);
        }

        $participants = User::whereHas('tickets', function($query) use ($eventId) {
            $query->where('event_id', $eventId)
                  ->where('status', 'valid');
        })
        ->select('id', 'first_name', 'last_name', 'email')
        ->distinct()
        ->get();

        return response()->json($participants);
    }

    /**
     * Supprimer un message
     */
    public function destroy($id)
    {
        $organizerId = Auth::id();

        $message = Message::where('sender_id', $organizerId)
                         ->findOrFail($id);

        $message->delete();

        return redirect()->route('organizer.messages.index')
                       ->with('success', 'Message supprimé avec succès.');
    }

    /**
     * Marquer un message comme lu/non lu
     */
    public function toggleRead($id)
    {
        $organizerId = Auth::id();

        $message = Message::where('recipient_id', $organizerId)
                         ->findOrFail($id);

        $message->update(['is_read' => !$message->is_read]);

        return response()->json([
            'success' => true,
            'is_read' => $message->is_read
        ]);
    }
}
