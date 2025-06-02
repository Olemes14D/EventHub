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
        // Événements en vedette pour la page d'accueil
        $featuredEvents = Event::with(['category', 'organizer', 'ticketTypes'])
            ->published()
            ->public()
            ->featured()
            ->upcoming()
            ->limit(6)
            ->get();

        // Prochains événements
        $upcomingEvents = Event::with(['category', 'organizer', 'ticketTypes'])
            ->published()
            ->public()
            ->upcoming()
            ->limit(8)
            ->get();

        // Toutes les catégories
        $categories = Category::all();

        // Récupérer toutes les villes distinctes des événements publiés
        $cities = Event::published()
            ->public()
            ->whereNotNull('venue_city')
            ->where('venue_city', '!=', '')
            ->distinct()
            ->pluck('venue_city')
            ->sort()
            ->values()
            ->toArray();

        // Alternative si vous voulez inclure les événements à venir uniquement
        // $cities = Event::published()
        //     ->public()
        //     ->upcoming()
        //     ->whereNotNull('venue_city')
        //     ->where('venue_city', '!=', '')
        //     ->distinct()
        //     ->pluck('venue_city')
        //     ->sort()
        //     ->values()
        //     ->toArray();

        // Tous les événements pour les filtres et la recherche
        $events = Event::with(['category', 'organizer', 'ticketTypes'])
            ->published()
            ->public()
            ->upcoming()
            ->orderBy('start_date', 'asc')
            ->get();

        // Statistiques (optionnel)
        $totalEvents = Event::published()->public()->upcoming()->count();
        $totalCategories = Category::count();

        return view('home.index', compact(
            'featuredEvents',
            'upcomingEvents',
            'events',
            'categories',
            'cities',
            'totalEvents',
            'totalCategories'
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
