<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class LivestreamingController extends Controller
{
    /**
     * Afficher la liste des événements avec livestreaming
     */
    public function index(Request $request)
    {
        $organizerId = Auth::id();

        $events = Event::where('organizer_id', $organizerId)
                      ->whereIn('venue_type', ['virtual', 'hybrid'])
                      ->with(['category', 'tickets'])
                      ->orderBy('start_date', 'desc')
                      ->paginate(15);

        // Statistiques du livestreaming
        $streamStats = [
            'total_streams' => Event::where('organizer_id', $organizerId)
                                  ->whereIn('venue_type', ['virtual', 'hybrid'])
                                  ->whereNotNull('livestream_url')
                                  ->count(),
            'active_streams' => Event::where('organizer_id', $organizerId)
                                   ->whereIn('venue_type', ['virtual', 'hybrid'])
                                   ->where('status', 'published')
                                   ->where('start_date', '<=', now())
                                   ->where('end_date', '>=', now())
                                   ->count(),
            'upcoming_streams' => Event::where('organizer_id', $organizerId)
                                     ->whereIn('venue_type', ['virtual', 'hybrid'])
                                     ->where('status', 'published')
                                     ->where('start_date', '>', now())
                                     ->count(),
            'total_viewers' => $this->getTotalViewers($organizerId)
        ];

        return view('organizer.livestreaming.index', compact('events', 'streamStats'));
    }

    /**
     * Afficher le formulaire de configuration du livestreaming
     */
    public function create($eventId = null)
    {
        $organizerId = Auth::id();

        if ($eventId) {
            $event = Event::where('id', $eventId)
                         ->where('organizer_id', $organizerId)
                         ->firstOrFail();
        } else {
            $event = null;
        }

        // Récupérer les événements virtuels/hybrides sans livestream configuré
        $availableEvents = Event::where('organizer_id', $organizerId)
                                ->whereIn('venue_type', ['virtual', 'hybrid'])
                                ->where('status', '!=', 'cancelled')
                                ->whereNull('livestream_url')
                                ->select('id', 'title', 'start_date')
                                ->get();

        return view('organizer.livestreaming.create', compact('event', 'availableEvents'));
    }

    /**
     * Configurer le livestreaming pour un événement
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required|exists:events,id',
            'stream_platform' => 'required|in:youtube,twitch,facebook,custom',
            'stream_url' => 'required|url',
            'stream_key' => 'nullable|string',
            'chat_enabled' => 'boolean',
            'recording_enabled' => 'boolean',
            'stream_quality' => 'required|in:720p,1080p,4k',
            'max_viewers' => 'nullable|integer|min:1',
            'stream_title' => 'nullable|string|max:255',
            'stream_description' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $organizerId = Auth::id();

        // Vérifier que l'organisateur possède cet événement
        $event = Event::where('id', $request->event_id)
                     ->where('organizer_id', $organizerId)
                     ->whereIn('venue_type', ['virtual', 'hybrid'])
                     ->firstOrFail();

        try {
            // Générer un stream key sécurisé si non fourni
            $streamKey = $request->stream_key ?: $this->generateStreamKey();

            // Mettre à jour l'événement avec les informations de livestream
            $event->update([
                'livestream_url' => $request->stream_url,
                'livestream_config' => json_encode([
                    'platform' => $request->stream_platform,
                    'stream_key' => encrypt($streamKey),
                    'chat_enabled' => $request->boolean('chat_enabled'),
                    'recording_enabled' => $request->boolean('recording_enabled'),
                    'stream_quality' => $request->stream_quality,
                    'max_viewers' => $request->max_viewers,
                    'stream_title' => $request->stream_title ?: $event->title,
                    'stream_description' => $request->stream_description,
                    'created_at' => now(),
                    'updated_at' => now()
                ])
            ]);

            // Notifier les participants que le livestream est disponible
            $this->notifyParticipants($event);

            return redirect()->route('organizer.livestreaming.show', $event->id)
                           ->with('success', 'Configuration du livestreaming enregistrée avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Erreur lors de la configuration du livestreaming.')
                           ->withInput();
        }
    }

    /**
     * Afficher les détails du livestreaming d'un événement
     */
    public function show($eventId)
    {
        $organizerId = Auth::id();

        $event = Event::where('id', $eventId)
                     ->where('organizer_id', $organizerId)
                     ->with(['tickets.user'])
                     ->firstOrFail();

        $streamConfig = $event->livestream_config ? json_decode($event->livestream_config, true) : null;

        // Statistiques du stream
        $streamAnalytics = [
            'registered_participants' => $event->tickets->unique('user_id')->count(),
            'current_viewers' => $this->getCurrentViewers($event->id),
            'peak_viewers' => $this->getPeakViewers($event->id),
            'average_watch_time' => $this->getAverageWatchTime($event->id),
            'chat_messages' => $this->getChatMessageCount($event->id)
        ];

        return view('organizer.livestreaming.show', compact('event', 'streamConfig', 'streamAnalytics'));
    }

    /**
     * Modifier la configuration du livestreaming
     */
    public function edit($eventId)
    {
        $organizerId = Auth::id();

        $event = Event::where('id', $eventId)
                     ->where('organizer_id', $organizerId)
                     ->whereIn('venue_type', ['virtual', 'hybrid'])
                     ->firstOrFail();

        $streamConfig = $event->livestream_config ? json_decode($event->livestream_config, true) : null;

        return view('organizer.livestreaming.edit', compact('event', 'streamConfig'));
    }

    /**
     * Mettre à jour la configuration du livestreaming
     */
    public function update(Request $request, $eventId)
    {
        $validator = Validator::make($request->all(), [
            'stream_platform' => 'required|in:youtube,twitch,facebook,custom',
            'stream_url' => 'required|url',
            'stream_key' => 'nullable|string',
            'chat_enabled' => 'boolean',
            'recording_enabled' => 'boolean',
            'stream_quality' => 'required|in:720p,1080p,4k',
            'max_viewers' => 'nullable|integer|min:1',
            'stream_title' => 'nullable|string|max:255',
            'stream_description' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $organizerId = Auth::id();

        $event = Event::where('id', $eventId)
                     ->where('organizer_id', $organizerId)
                     ->whereIn('venue_type', ['virtual', 'hybrid'])
                     ->firstOrFail();

        try {
            $currentConfig = $event->livestream_config ? json_decode($event->livestream_config, true) : [];

            // Conserver le stream key existant si non modifié
            $streamKey = $request->stream_key ?:
                        (isset($currentConfig['stream_key']) ? decrypt($currentConfig['stream_key']) : $this->generateStreamKey());

            $event->update([
                'livestream_url' => $request->stream_url,
                'livestream_config' => json_encode([
                    'platform' => $request->stream_platform,
                    'stream_key' => encrypt($streamKey),
                    'chat_enabled' => $request->boolean('chat_enabled'),
                    'recording_enabled' => $request->boolean('recording_enabled'),
                    'stream_quality' => $request->stream_quality,
                    'max_viewers' => $request->max_viewers,
                    'stream_title' => $request->stream_title ?: $event->title,
                    'stream_description' => $request->stream_description,
                    'created_at' => $currentConfig['created_at'] ?? now(),
                    'updated_at' => now()
                ])
            ]);

            return redirect()->route('organizer.livestreaming.show', $eventId)
                           ->with('success', 'Configuration mise à jour avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Erreur lors de la mise à jour.')
                           ->withInput();
        }
    }

    /**
     * Démarrer le livestream
     */
    public function startStream($eventId)
    {
        $organizerId = Auth::id();

        $event = Event::where('id', $eventId)
                     ->where('organizer_id', $organizerId)
                     ->firstOrFail();

        try {
            // Marquer le stream comme démarré
            $config = json_decode($event->livestream_config, true);
            $config['stream_status'] = 'live';
            $config['stream_started_at'] = now();

            $event->update(['livestream_config' => json_encode($config)]);

            // Notifier les participants que le stream a commencé
            $this->notifyStreamStart($event);

            return response()->json([
                'success' => true,
                'message' => 'Livestream démarré avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du démarrage du stream.'
            ], 500);
        }
    }

    /**
     * Arrêter le livestream
     */
    public function stopStream($eventId)
    {
        $organizerId = Auth::id();

        $event = Event::where('id', $eventId)
                     ->where('organizer_id', $organizerId)
                     ->firstOrFail();

        try {
            $config = json_decode($event->livestream_config, true);
            $config['stream_status'] = 'ended';
            $config['stream_ended_at'] = now();

            // Calculer la durée du stream
            if (isset($config['stream_started_at'])) {
                $config['stream_duration'] = now()->diffInMinutes($config['stream_started_at']);
            }

            $event->update(['livestream_config' => json_encode($config)]);

            return response()->json([
                'success' => true,
                'message' => 'Livestream arrêté avec succès.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'arrêt du stream.'
            ], 500);
        }
    }

    /**
     * Supprimer la configuration du livestreaming
     */
    public function destroy($eventId)
    {
        $organizerId = Auth::id();

        $event = Event::where('id', $eventId)
                     ->where('organizer_id', $organizerId)
                     ->firstOrFail();

        $event->update([
            'livestream_url' => null,
            'livestream_config' => null
        ]);

        return redirect()->route('organizer.livestreaming.index')
                       ->with('success', 'Configuration du livestreaming supprimée.');
    }

    /**
     * Méthodes privées utilitaires
     */
    private function generateStreamKey()
    {
        return 'sk_' . Str::random(32);
    }

    private function getTotalViewers($organizerId)
    {
        // Cette méthode nécessiterait une table dédiée pour le tracking des viewers
        // Pour l'instant, on retourne une valeur par défaut
        return Event::where('organizer_id', $organizerId)
                   ->whereNotNull('livestream_url')
                   ->withCount('tickets')
                   ->get()
                   ->sum('tickets_count');
    }

    private function getCurrentViewers($eventId)
    {
        // Logique pour récupérer le nombre de viewers actuels
        // Nécessiterait une intégration avec l'API de streaming ou un système de tracking
        return rand(0, 50); // Valeur de démonstration
    }

    private function getPeakViewers($eventId)
    {
        // Logique pour récupérer le pic de viewers
        return rand(0, 100); // Valeur de démonstration
    }

    private function getAverageWatchTime($eventId)
    {
        // Logique pour calculer le temps de visionnage moyen
        return rand(10, 120); // En minutes, valeur de démonstration
    }

    private function getChatMessageCount($eventId)
    {
        // Logique pour compter les messages du chat
        return rand(0, 200); // Valeur de démonstration
    }

    private function notifyParticipants($event)
    {
        $participants = User::whereHas('tickets', function($query) use ($event) {
            $query->where('event_id', $event->id)
                  ->where('status', 'valid');
        })->get();

        foreach ($participants as $participant) {
            $participant->notifications()->create([
                'type' => 'livestream_available',
                'title' => 'Livestream disponible',
                'message' => 'Le livestream pour l\'événement "' . $event->title . '" est maintenant configuré.',
                'data' => json_encode([
                    'event_id' => $event->id,
                    'event_title' => $event->title,
                    'stream_url' => $event->livestream_url
                ]),
                'is_read' => false
            ]);
        }
    }

    private function notifyStreamStart($event)
    {
        $participants = User::whereHas('tickets', function($query) use ($event) {
            $query->where('event_id', $event->id)
                  ->where('status', 'valid');
        })->get();

        foreach ($participants as $participant) {
            $participant->notifications()->create([
                'type' => 'livestream_started',
                'title' => 'Livestream en cours',
                'message' => 'Le livestream de "' . $event->title . '" a commencé !',
                'data' => json_encode([
                    'event_id' => $event->id,
                    'event_title' => $event->title,
                    'stream_url' => $event->livestream_url
                ]),
                'is_read' => false
            ]);
        }
    }
}
