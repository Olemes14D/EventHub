<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventView;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EventController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        return view('events.create', compact('categories'));
    }

    public function store(Request $request)
    {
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
                $validated['gallery'] = $galleryPaths; // Laravel cast automatiquement en JSON
            }

            // Assignation de l'organisateur
            $validated['organizer_id'] = auth()->id();

            // Statut par défaut
            $validated['status'] = 'draft';

            // Création de l'événement
            $event = Event::create($validated);

            // dd($validated['ticket_types']);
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
                    'redirect' => route('organizer.events.show', $event)
                ], 201);
            }

            return redirect()
                ->route('organizer.events.show', $event)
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

    public function index(Request $request)
    {
        $query = Event::with(['category', 'organizer', 'ticketTypes'])
            ->published()
            ->public()
            ->upcoming();

        // Filtres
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

        return view('events.index', compact('events', 'categories', 'cities'));
    }

    public function show(Event $event)
    {
        // Vérifier que l'événement est visible
        if ($event->status !== 'published' || $event->visibility !== 'public') {
            abort(404);
        }

        // Enregistrer la vue
        $this->recordView($event);

        // Charger les relations nécessaires
        $event->load(['category', 'organizer', 'ticketTypes']);

        // Événements similaires
        $similarEvents = Event::published()
            ->public()
            ->upcoming()
            ->where('category_id', $event->category_id)
            ->where('id', '!=', $event->id)
            ->withCount('views')
            ->limit(4)
            ->get();

        return view('events.show', compact('event', 'similarEvents'));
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

    public function filter(Request $request)
    {
        // Même logique que index() mais pour AJAX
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
}
