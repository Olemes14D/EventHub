<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventView;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Traits\HasEventPermissions;

class EventController extends Controller
{

    use HasEventPermissions;
    public function __construct()
    {
        // Middlewares Spatie pour les permissions globales
        $this->middleware('auth')->except(['index', 'show', 'popular', 'trending', 'search']);
        $this->middleware('permission:view-events')->only(['index', 'show']);
        $this->middleware('permission:create-events')->only(['create', 'store']);
        $this->middleware('permission:edit-events')->only(['edit', 'update']);
        $this->middleware('permission:delete-events')->only(['destroy']);
    }

    /**
     * Display a listing of events
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Event::with(['category', 'organizer', 'ticketTypes']);

        // Filtrer selon le rôle et les permissions
        if ($user && $user->hasRole('admin')) {
            // Admin voit tout
        } elseif ($user && $user->hasRole('organizer')) {
            // Organisateurs voient leurs événements + publics + ceux de leur équipe
            $query->where(function ($q) use ($user) {
                $q->where('organizer_id', $user->id)
                  ->orWhere('visibility', 'public')
                  ->orWhereHas('team', function ($teamQuery) use ($user) {
                      $teamQuery->where('user_id', $user->id);
                  });
            });
        } else {
            // Visiteurs et participants voient seulement les publics et publiés
            $query->published()->public()->upcoming();
        }

        // Filtres existants
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('venue_name', 'like', '%' . $request->search . '%')
                  ->orWhere('venue_city', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('venue_city')) {
            $query->where('venue_city', $request->venue_city);
        }

        if ($request->filled('venue_type')) {
            $query->where('venue_type', $request->venue_type);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }

        if ($request->filled('price_range')) {
            $this->applyPriceFilter($query, $request->price_range);
        }

        if ($request->boolean('available_only')) {
            $query->whereHas('ticketTypes', function ($q) {
                $q->where('quantity_available', '>', 'quantity_sold')
                  ->where('status', 'active');
            });
        }

        // Tri
        $this->applySorting($query, $request->get('sort', 'start_date_asc'));

        // Événements en vedette en premier
        $query->orderBy('featured', 'desc');

        $events = $query->paginate(12);

        // Pour AJAX
        if ($request->wantsJson()) {
            return response()->json([
                'events' => $events->items(),
                'total' => $events->total(),
                'current_page' => $events->currentPage(),
                'last_page' => $events->lastPage()
            ]);
        }

        $categories = Category::all();
        $cities = Event::distinct()->pluck('venue_city')->filter();

        return view('organizer.events.index', compact('events', 'categories', 'cities'));
    }

    /**
     * Show event details
     */
    public function show(Event $event)
    {
        // Vérification personnalisée de la visibilité
        $this->authorizeEventAction('view', $event);

        $event->load(['category', 'organizer', 'ticketTypes', 'team.user']);

        // Enregistrer la vue
        $this->recordView($event);

        // Événements similaires
        $similarEvents = Event::published()
            ->public()
            ->upcoming()
            ->where('category_id', $event->category_id)
            ->where('id', '!=', $event->id)
            ->withCount('views')
            ->limit(4)
            ->get();

            $event->tags = json_decode($event->tags);
        return view('organizer.events.show', compact('event', 'similarEvents'));
    }


    /**
     * Show form to create new event
     */
    public function create()
    {
        $this->authorizeEventAction('create');

        $categories = Category::all();

        return view('organizer.events.create', compact('categories'));
    }

    /**
     * Store new event
     */
    public function store(Request $request)
    {
        $this->authorizeEventAction('create');

        // Validation des données
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'timezone' => 'required|string',
            'venue_type' => 'required|in:physical,virtual,hybrid',
            'venue_name' => 'nullable|string|max:255',
            'venue_address' => 'nullable|string',
            'venue_city' => 'nullable|string|max:255',
            'venue_country' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'max_capacity' => 'nullable|integer|min:1',
            'is_recurring' => 'boolean',
            'recurrence_pattern' => 'nullable|json',
            'livestream_url' => 'nullable|url',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'visibility' => 'required|in:public,private,unlisted',
            'registration_deadline' => 'nullable|date|before:start_date',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'featured' => 'boolean',

            // Validation des types de billets
            'ticket_types' => 'required|array|min:1',
            'ticket_types.*.name' => 'required|string|max:255',
            'ticket_types.*.description' => 'nullable|string',
            'ticket_types.*.price' => 'required|numeric|min:0',
            'ticket_types.*.currency' => 'required|string|size:3',
            'ticket_types.*.quantity_available' => 'required|integer|min:1',
            'ticket_types.*.sale_start_date' => 'nullable|date|before:start_date',
            'ticket_types.*.sale_end_date' => 'nullable|date|before:start_date',
            'ticket_types.*.min_quantity_per_order' => 'nullable|integer|min:1',
            'ticket_types.*.max_quantity_per_order' => 'nullable|integer|min:1',
            'ticket_types.*.access_type' => 'required|in:physical,virtual,both',
        ]);

        try {
            DB::beginTransaction();

            // Traitement de l'image de couverture
            if ($request->hasFile('cover_image')) {
                $coverImagePath = $request->file('cover_image')->store('events/covers', 'public');
                $validated['cover_image'] = $coverImagePath;
            }

            // Traitement de la galerie
            if ($request->hasFile('gallery')) {
                $galleryPaths = [];
                foreach ($request->file('gallery') as $file) {
                    $galleryPaths[] = $file->store('events/gallery', 'public');
                }
                $validated['gallery'] = $galleryPaths;
            }

            // Assignation de l'organisateur
            $validated['organizer_id'] = Auth::id();

            // Statut par défaut
            $validated['status'] = 'draft';

            // Création de l'événement
            $event = Event::create($validated);

            // Création des types de billets
            foreach ($validated['ticket_types'] as $ticketTypeData) {
                $ticketTypeData['event_id'] = $event->id;
                $ticketTypeData['quantity_sold'] = 0;
                $ticketTypeData['status'] = 'active';

                $event->ticketTypes()->create($ticketTypeData);
            }

            DB::commit();

            // Notification de succès
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Événement créé avec succès',
                    'event' => $event->load(['category', 'ticketTypes']),
                    'redirect' => route('events.show', $event)
                ], 201);
            }

            return redirect()
                ->route('events.show', $event)
                ->with('success', 'Événement créé avec succès');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Erreur lors de la création de l\'événement: ' . $e->getMessage());

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Une erreur est survenue lors de la création de l\'événement',
                    'errors' => ['general' => 'Erreur interne du serveur']
                ], 500);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la création de l\'événement');
        }
    }

    /**
     * Show form to edit event
     */
    public function edit(Event $event)
    {
        $this->authorizeEventAction('manage', $event);

        $categories = Category::all();

        return view('organizer.events.edit', compact('event', 'categories'));
    }

    /**
     * Update event
     */
    public function update(Request $request, Event $event)
    {
        $this->authorizeEventAction('manage', $event);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'nullable|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'timezone' => 'required|string',
            'venue_type' => 'required|in:physical,virtual,hybrid',
            'venue_name' => 'nullable|string|max:255',
            'venue_address' => 'nullable|string',
            'venue_city' => 'nullable|string|max:255',
            'venue_country' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'max_capacity' => 'nullable|integer|min:1',
            'visibility' => 'required|in:public,private,unlisted',
            'registration_deadline' => 'nullable|date|before:start_date',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
            'featured' => 'boolean',
        ]);

        try {
            // Traitement des fichiers si présents
            if ($request->hasFile('cover_image')) {
                $coverImagePath = $request->file('cover_image')->store('events/covers', 'public');
                $validated['cover_image'] = $coverImagePath;
            }

            if ($request->hasFile('gallery')) {
                $galleryPaths = [];
                foreach ($request->file('gallery') as $file) {
                    $galleryPaths[] = $file->store('events/gallery', 'public');
                }
                $validated['gallery'] = $galleryPaths;
            }

            $event->update($validated);

            return redirect()
                ->route('events.show', $event)
                ->with('success', 'Événement mis à jour avec succès !');

        } catch (\Exception $e) {
            Log::error('Erreur lors de la mise à jour de l\'événement: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Une erreur est survenue lors de la mise à jour');
        }
    }

    /**
     * Delete event
     */
    public function destroy(Event $event)
    {
        $this->authorizeEventAction('manage', $event);

        // Vérifier qu'il n'y a pas de billets vendus
        if ($event->tickets()->where('status', 'valid')->count() > 0) {
            return back()->with('error', 'Impossible de supprimer un événement avec des billets vendus.');
        }

        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('success', 'Événement supprimé avec succès !');
    }

    /**
     * Show event analytics
     */
    public function analytics(Event $event)
    {
        $this->authorizeEventAction('analytics', $event);

        // Statistiques de base
        $stats = [
            'total_views' => $event->views()->count(),
            'unique_views' => $event->views()->distinct('ip_address')->count(),
            'tickets_sold' => $event->tickets()->where('status', 'valid')->count(),
            'revenue' => $event->orders()->where('status', 'completed')->sum('total_amount'),
            'favorites' => $event->favorites()->count(),
        ];

        // Vues par jour (30 derniers jours)
        $viewsByDay = $event->views()
            ->where('viewed_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(viewed_at) as date, COUNT(*) as views')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Répartition des billets par type
        $ticketsByType = $event->ticketTypes()
            ->with('tickets')
            ->get()
            ->map(function ($ticketType) {
                return [
                    'name' => $ticketType->name,
                    'sold' => $ticketType->tickets()->where('status', 'valid')->count(),
                    'available' => $ticketType->quantity_available,
                ];
            });

        return view('events.analytics', compact('event', 'stats', 'viewsByDay', 'ticketsByType'));
    }

    /**
     * Manage event team
     */
    public function team(Event $event)
    {
        $this->authorizeEventAction('manage', $event);

        if (!Auth::user()->can('manage-event-team')) {
            abort(403, 'Vous ne pouvez pas gérer l\'équipe de cet événement.');
        }

        $event->load('team.user');

        return view('events.team', compact('event'));
    }

    /**
     * Add team member
     */
    public function addTeamMember(Request $request, Event $event)
    {
        $this->authorizeEventAction('manage', $event);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'role' => 'required|in:organizer,moderator,assistant',
            'permissions' => 'array',
        ]);

        $event->addTeamMember(
            $validated['user_id'],
            $validated['role'],
            $validated['permissions'] ?? []
        );

        return back()->with('success', 'Membre ajouté à l\'équipe !');
    }

    /**
     * Événements populaires (les plus vus)
     */
    public function popular(Request $request)
    {
        $events = Event::published()
            ->public()
            ->upcoming()
            ->withCount('views')
            ->orderByDesc('views_count')
            ->limit($request->get('limit', 8))
            ->get();

        if ($request->wantsJson()) {
            return response()->json($events);
        }

        return view('events.popular', compact('events'));
    }

    /**
     * Événements tendance (les plus vus récemment)
     */
    public function trending(Request $request)
    {
        $days = $request->get('days', 7);

        $events = Event::published()
            ->public()
            ->upcoming()
            ->withCount(['views' => function ($query) use ($days) {
                $query->where('viewed_at', '>=', now()->subDays($days));
            }])
            ->orderByDesc('views_count')
            ->limit($request->get('limit', 10))
            ->get();

        if ($request->wantsJson()) {
            return response()->json($events);
        }

        return view('events.trending', compact('events', 'days'));
    }

    /**
     * Recherche d'événements
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        if (empty($query)) {
            return response()->json([]);
        }

        $events = Event::published()
            ->public()
            ->upcoming()
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', '%' . $query . '%')
                  ->orWhere('description', 'like', '%' . $query . '%')
                  ->orWhere('venue_name', 'like', '%' . $query . '%')
                  ->orWhere('venue_city', 'like', '%' . $query . '%');
            })
            ->withCount('views')
            ->orderByDesc('views_count')
            ->limit(10)
            ->get(['id', 'title', 'start_date', 'venue_name', 'venue_city', 'cover_image']);

        return response()->json($events);
    }

    /**
     * Filtrage des événements (pour AJAX)
     */
    public function filter(Request $request)
    {
        return $this->index($request);
    }

    /**
     * Enregistrer une vue d'événement
     */
    private function recordView(Event $event)
    {
        $userId = auth()->id();
        $ipAddress = request()->ip();
        $userAgent = request()->userAgent();

        // Éviter les doublons pour le même utilisateur/IP dans la même heure
        $existingView = EventView::where('event_id', $event->id)
            ->where(function ($query) use ($userId, $ipAddress) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('ip_address', $ipAddress);
                }
            })
            ->where('viewed_at', '>=', now()->subHour())
            ->exists();

        if (!$existingView) {
            EventView::create([
                'event_id' => $event->id,
                'user_id' => $userId,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'referrer' => request()->header('referer'),
                'viewed_at' => now(),
            ]);
        }
    }

    /**
     * Appliquer le filtre de prix
     */
    private function applyPriceFilter($query, $priceRange)
    {
        switch ($priceRange) {
            case 'free':
                $query->whereHas('ticketTypes', function ($q) {
                    $q->where('price', 0);
                });
                break;
            case '0-50':
                $query->whereHas('ticketTypes', function ($q) {
                    $q->whereBetween('price', [0, 50]);
                });
                break;
            case '50-100':
                $query->whereHas('ticketTypes', function ($q) {
                    $q->whereBetween('price', [50, 100]);
                });
                break;
            case '100+':
                $query->whereHas('ticketTypes', function ($q) {
                    $q->where('price', '>', 100);
                });
                break;
        }
    }

    /**
     * Appliquer le tri
     */
    private function applySorting($query, $sort)
    {
        switch ($sort) {
            case 'start_date_asc':
                $query->orderBy('start_date', 'asc');
                break;
            case 'start_date_desc':
                $query->orderBy('start_date', 'desc');
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            case 'created_at_desc':
                $query->orderBy('created_at', 'desc');
                break;
            case 'popular':
                $query->withCount('views')->orderByDesc('views_count');
                break;
            case 'trending':
                $query->withCount(['views' => function ($q) {
                    $q->where('viewed_at', '>=', now()->subDays(7));
                }])->orderByDesc('views_count');
                break;
            default:
                $query->orderBy('start_date', 'asc');
        }
    }

    public function publish(Event $event)
    {
        $event->status = 'published';  // ou 'active', selon ta logique
        $event->save();

        return redirect()->route('admin.dashboard')->with('success', 'Événement publié avec succès.');
    }
     public function cancel(Event $event, Request $request)
    {
        // Exemple simple : changer le statut à 'cancelled'
        $event->status = 'cancelled';
        $event->save();

        return redirect()->back()->with('success', 'Événement annulé avec succès.');
    }
}
