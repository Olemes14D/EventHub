<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\EventView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class PublicEventController extends Controller
{
    /**
     * Afficher la page d'accueil avec les événements à la une
     */
    public function index()
    {
        // Événements à la une (mis en cache pour 1 heure)
        $featuredEvents = Cache::remember('featured_events', 3600, function () {
            return Event::with(['category', 'organizer'])
                ->where('status', 'published')
                ->where('visibility', 'public')
                ->where('featured', true)
                ->where('start_date', '>', now())
                ->orderBy('start_date', 'asc')
                ->limit(6)
                ->get();
        });

        // Événements populaires (basés sur les vues) - VERSION CORRIGÉE
        $popularEvents = Cache::remember('popular_events', 1800, function () {
            // D'abord, récupérer les IDs des événements les plus vus
            $popularEventIds = Event::leftJoin('event_views', 'events.id', '=', 'event_views.event_id')
                ->selectRaw('events.id, COUNT(event_views.id) as views_count')
                ->where('events.status', 'published')
                ->where('events.visibility', 'public')
                ->where('events.start_date', '>', now())
                ->groupBy('events.id')
                ->orderBy('views_count', 'desc')
                ->limit(8)
                ->pluck('events.id');

            // Si aucun événement n'a de vues, retourner les événements les plus récents
            if ($popularEventIds->isEmpty()) {
                return Event::with(['category', 'organizer'])
                    ->where('status', 'published')
                    ->where('visibility', 'public')
                    ->where('start_date', '>', now())
                    ->orderBy('created_at', 'desc')
                    ->limit(8)
                    ->get();
            }

            // Ensuite, récupérer les événements complets dans l'ordre
            return Event::with(['category', 'organizer'])
                ->whereIn('id', $popularEventIds)
                ->orderByRaw('FIELD(id, ' . $popularEventIds->implode(',') . ')')
                ->get();
        });

        // Événements récents
        $recentEvents = Event::with(['category', 'organizer'])
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('start_date', '>', now())
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // Catégories avec nombre d'événements
        $categories = Category::withCount(['events' => function ($query) {
            $query->where('status', 'published')
                ->where('visibility', 'public')
                ->where('start_date', '>', now());
        }])
        ->having('events_count', '>', 0)
        ->orderBy('events_count', 'desc')
        ->limit(8)
        ->get();

        return view('home.index', compact(
            'featuredEvents',
            'popularEvents',
            'recentEvents',
            'categories'
        ));
    }

    /**
     * Afficher le catalogue des événements avec filtres
     */
    public function catalog(Request $request)
    {
        $query = Event::with(['category', 'organizer'])
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('start_date', '>', now());

        // Filtres
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('city')) {
            $query->where('venue_city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('country')) {
            $query->where('venue_country', 'like', '%' . $request->country . '%');
        }

        if ($request->filled('venue_type')) {
            $query->where('venue_type', $request->venue_type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('start_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('start_date', '<=', $request->date_to);
        }

        if ($request->filled('price_min') || $request->filled('price_max')) {
            $query->whereHas('ticketTypes', function ($q) use ($request) {
                if ($request->filled('price_min')) {
                    $q->where('price', '>=', $request->price_min);
                }
                if ($request->filled('price_max')) {
                    $q->where('price', '<=', $request->price_max);
                }
            });
        }

        // Recherche textuelle
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('short_description', 'like', '%' . $search . '%')
                  ->orWhereJsonContains('tags', $search);
            });
        }

        // Tri
        $sortBy = $request->get('sort', 'date_asc');
        switch ($sortBy) {
            case 'date_desc':
                $query->orderBy('start_date', 'desc');
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            case 'created_desc':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('start_date', 'asc');
        }

        // Pagination
        $events = $query->paginate(12)->withQueryString();

        // Données pour les filtres
        $categories = Category::orderBy('name')->get();
        $cities = Event::select('venue_city')
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('venue_city', '!=', '')
            ->distinct()
            ->orderBy('venue_city')
            ->pluck('venue_city');

        $countries = Event::select('venue_country')
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('venue_country', '!=', '')
            ->distinct()
            ->orderBy('venue_country')
            ->pluck('venue_country');

        return view('public.catalog', compact(
            'events',
            'categories',
            'cities',
            'countries'
        ));
    }

    /**
     * Afficher les détails d'un événement
     */
    public function show($id, Request $request)
    {
        $event = Event::with([
            'category',
            'organizer',
            'ticketTypes' => function ($query) {
                $query->where('status', 'active')
                      ->where('sale_start_date', '<=', now())
                      ->where(function ($q) {
                          $q->whereNull('sale_end_date')
                            ->orWhere('sale_end_date', '>=', now());
                      });
            }
        ])
        ->where('status', 'published')
        ->where(function ($query) {
            $query->where('visibility', 'public')
                  ->orWhere(function ($q) {
                      $q->where('visibility', 'unlisted');
                  });
        })
        ->findOrFail($id);

        // Enregistrer la vue (seulement si ce n'est pas l'organisateur)
        if (!Auth::check() || Auth::id() !== $event->organizer_id) {
            $this->recordEventView($event, $request);
        }

        // Événements similaires
        $similarEvents = Event::with(['category', 'organizer'])
            ->where('id', '!=', $event->id)
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('start_date', '>', now())
            ->where(function ($query) use ($event) {
                $query->where('category_id', $event->category_id)
                      ->orWhere('venue_city', $event->venue_city);
            })
            ->orderBy('start_date', 'asc')
            ->limit(4)
            ->get();

        // Vérifier si l'utilisateur a mis cet événement en favori
        $isFavorite = Auth::check()
            ? Auth::user()->favoriteEvents()->where('event_id', $event->id)->exists()
            : false;

        // Calculer les statistiques
        $totalTicketsSold = $event->ticketTypes->sum('quantity_sold');
        $availableCapacity = $event->max_capacity ? $event->max_capacity - $totalTicketsSold : null;

        return view('public.event-detail', compact(
            'event',
            'similarEvents',
            'isFavorite',
            'totalTicketsSold',
            'availableCapacity'
        ));
    }

    /**
     * Recherche avancée d'événements
     */
    public function search(Request $request)
    {
        if (!$request->filled('q')) {
            return redirect()->route('public.events.catalog');
        }

        $searchTerm = $request->q;

        $events = Event::with(['category', 'organizer'])
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('start_date', '>', now())
            ->where(function ($query) use ($searchTerm) {
                $query->where('title', 'like', '%' . $searchTerm . '%')
                      ->orWhere('description', 'like', '%' . $searchTerm . '%')
                      ->orWhere('short_description', 'like', '%' . $searchTerm . '%')
                      ->orWhere('venue_name', 'like', '%' . $searchTerm . '%')
                      ->orWhere('venue_city', 'like', '%' . $searchTerm . '%')
                      ->orWhereJsonContains('tags', $searchTerm)
                      ->orWhereHas('category', function ($q) use ($searchTerm) {
                          $q->where('name', 'like', '%' . $searchTerm . '%');
                      })
                      ->orWhereHas('organizer', function ($q) use ($searchTerm) {
                          $q->where('first_name', 'like', '%' . $searchTerm . '%')
                            ->orWhere('last_name', 'like', '%' . $searchTerm . '%');
                      });
            })
            ->orderBy('start_date', 'asc')
            ->paginate(12)
            ->withQueryString();

        return view('public.search-results', compact('events', 'searchTerm'));
    }

    /**
     * Afficher les événements par catégorie
     */
    public function byCategory($categorySlug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();

        $events = Event::with(['category', 'organizer'])
            ->where('category_id', $category->id)
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('start_date', '>', now())
            ->orderBy('start_date', 'asc')
            ->paginate(12);

        return view('public.category-events', compact('events', 'category'));
    }

    /**
     * Ajouter/retirer un événement des favoris
     */
    public function toggleFavorite($eventId)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Vous devez être connecté'], 401);
        }

        $event = Event::findOrFail($eventId);
        $user = Auth::user();

        $favorite = $user->favoriteEvents()->where('event_id', $eventId)->first();

        if ($favorite) {
            $favorite->delete();
            $isFavorite = false;
            $message = 'Événement retiré des favoris';
        } else {
            $user->favoriteEvents()->create(['event_id' => $eventId]);
            $isFavorite = true;
            $message = 'Événement ajouté aux favoris';
        }

        return response()->json([
            'success' => true,
            'is_favorite' => $isFavorite,
            'message' => $message
        ]);
    }

    /**
     * Afficher les événements à venir
     */
    public function upcoming()
    {
        $events = Event::with(['category', 'organizer'])
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('start_date', '>', now())
            ->where('start_date', '<=', now()->addWeeks(2))
            ->orderBy('start_date', 'asc')
            ->paginate(12);

        return view('public.upcoming-events', compact('events'));
    }

    /**
     * Afficher les événements par ville
     */
    public function byCity($city)
    {
        $events = Event::with(['category', 'organizer'])
            ->where('venue_city', 'like', '%' . $city . '%')
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('start_date', '>', now())
            ->orderBy('start_date', 'asc')
            ->paginate(12);

        return view('public.city-events', compact('events', 'city'));
    }

    /**
     * API pour autocomplete de recherche
     */
    public function autocomplete(Request $request)
    {
        if (!$request->filled('term')) {
            return response()->json([]);
        }

        $term = $request->term;

        $suggestions = Event::select('title', 'id')
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('start_date', '>', now())
            ->where('title', 'like', '%' . $term . '%')
            ->limit(10)
            ->get()
            ->map(function ($event) {
                return [
                    'label' => $event->title,
                    'value' => $event->title,
                    'id' => $event->id
                ];
            });

        return response()->json($suggestions);
    }

    /**
     * Enregistrer une vue d'événement pour les statistiques
     */
    private function recordEventView(Event $event, Request $request)
    {
        // Éviter les doublons (même IP dans la dernière heure)
        $recentView = EventView::where('event_id', $event->id)
            ->where('ip_address', $request->ip())
            ->where('viewed_at', '>', now()->subHour())
            ->first();

        if (!$recentView) {
            EventView::create([
                'event_id' => $event->id,
                'user_id' => Auth::id(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'referrer' => $request->header('referer'),
                'viewed_at' => now()
            ]);
        }
    }
}
