<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Show the application home page.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Événements à la une (featured)
        $featuredEvents = Event::featured()
            ->published()
            ->public()
            ->upcoming()
            ->with(['category', 'organizer'])
            ->limit(6)
            ->get();

        // Événements populaires (les plus vus)
        $popularEvents = Event::getPopularEvents(8);

        // Événements récents
        $recentEvents = Event::published()
            ->public()
            ->upcoming()
            ->with(['category', 'organizer'])
            ->latest('created_at')
            ->limit(8)
            ->get();

        // AJOUT : Tous les événements pour la liste/grille principale
        $events = Event::published()
            ->public()
            ->upcoming()
            ->with(['category', 'organizer', 'ticketTypes'])
            ->orderBy('start_date', 'asc')
            ->paginate(12);

        // Événements par catégorie
        $categories = Category::withCount(['events' => function($query) {
            $query->published()->public()->upcoming();
        }])
        ->orderBy('events_count', 'desc')
        ->limit(8)
        ->get();

        // Récupérer les villes distinctes pour les filtres
        $cities = Event::published()
            ->public()
            ->upcoming()
            ->whereNotNull('venue_city')
            ->where('venue_city', '!=', '')
            ->distinct()
            ->pluck('venue_city')
            ->filter()
            ->sort()
            ->values();

        return view('home.index', compact(
            'featuredEvents',
            'popularEvents',
            'recentEvents',
            'events',           // AJOUT
            'categories',
            'cities'
        ));
    }
    


    /**
     * Récupérer les événements avec filtres via AJAX
     */
    public function getEvents(Request $request)
    {
        $query = Event::with(['category', 'organizer', 'ticketTypes'])
            ->published()
            ->public()
            ->upcoming();

        // Filtre par ville
        if ($request->filled('city')) {
            $query->where('venue_city', $request->city);
        }

        // Filtre par catégorie
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Recherche par titre
        if ($request->filled('search')) {
            $query->where('title', 'LIKE', '%' . $request->search . '%');
        }

        $events = $query->orderBy('start_date', 'asc')->paginate(12);

        if ($request->ajax()) {
            return response()->json([
                'events' => $events->items(),
                'pagination' => [
                    'current_page' => $events->currentPage(),
                    'last_page' => $events->lastPage(),
                    'total' => $events->total()
                ]
            ]);
        }

        return $events;
    }
}
