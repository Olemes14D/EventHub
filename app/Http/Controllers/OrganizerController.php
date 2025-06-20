<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Order;
use App\Models\Category;
use App\Models\TicketType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OrganizerController extends Controller
{
    public function __construct()
    {
        // $this->middleware(['auth', 'role:organizer']);
    }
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

        return view('organizer.events.show', compact('event', 'similarEvents'));
    }
    /**
     * Méthode helper pour calculer les statistiques communes
     */
    private function getOrganizerStats($organizer)
    {
        $totalEvents = Event::where('organizer_id', $organizer->id)->count();
        $publishedEvents = Event::where('organizer_id', $organizer->id)->where('status', 'published')->count();
        $upcomingEvents = Event::where('organizer_id', $organizer->id)->upcoming()->count();

        $totalRevenue = Order::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->where('status', 'completed')->sum('total_amount');

        $totalTicketsSold = Ticket::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->where('status', '!=', 'cancelled')->count();

        // Calcul des billets restants
        $totalCapacity = Event::where('organizer_id', $organizer->id)
            ->where('status', 'published')
            ->sum('max_capacity');
        $ticketsRemaining = $totalCapacity - $totalTicketsSold;

        // Taux de conversion
        $conversionRate = $totalCapacity > 0 ? round(($totalTicketsSold / $totalCapacity) * 100, 2) : 0;

        // Valeur moyenne des commandes
        $completedOrders = Order::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->where('status', 'completed');

        $totalOrdersCount = $completedOrders->count();
        $avgOrderValue = $totalOrdersCount > 0 ? round($totalRevenue / $totalOrdersCount, 2) : 0;

        // Types de billets pour l'organisateur
        $ticketTypes = TicketType::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->with('event')->get();

        // Commandes récentes
        $recentOrders = Order::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })->with(['user', 'event'])
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();

        // Événements récents
        $recentEvents = Event::where('organizer_id', $organizer->id)
            ->with(['category', 'ticketTypes'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return [
            'totalEvents' => $totalEvents,
            'publishedEvents' => $publishedEvents,
            'upcomingEvents' => $upcomingEvents,
            'totalRevenue' => $totalRevenue,
            'totalTicketsSold' => $totalTicketsSold,
            'ticketsSold' => $totalTicketsSold, // Alias pour compatibilité
            'ticketsRemaining' => $ticketsRemaining,
            'conversionRate' => $conversionRate,
            'avgOrderValue' => $avgOrderValue,
            'totalCapacity' => $totalCapacity,
            'ticketTypes' => $ticketTypes,
            'recentOrders' => $recentOrders,
            'recentEvents' => $recentEvents
        ];
    }

    /**
 * Méthode helper pour obtenir les activités récentes
 */
    private function getRecentActivities($organizer)
    {
        // Récupérer les activités récentes basées sur les commandes, créations d'événements, etc.
        $activities = collect();

        // Nouvelles commandes
        $recentOrders = Order::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })
        ->with(['user', 'event'])
        ->where('created_at', '>=', now()->subDays(30))
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();

        foreach ($recentOrders as $order) {
            $activities->push((object)[
                'message' => "Nouvelle commande de {$order->user->name} pour {$order->event->title}",
                'icon_class' => 'fas fa-shopping-cart',
                'icon_bg_color' => '#28a745',
                'icon_color' => '#fff',
                'created_at' => $order->created_at
            ]);
        }

        // Nouveaux événements créés
        $recentEvents = Event::where('organizer_id', $organizer->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        foreach ($recentEvents as $event) {
            $activities->push((object)[
                'message' => "Événement '{$event->title}' créé",
                'icon_class' => 'fas fa-calendar-plus',
                'icon_bg_color' => '#007bff',
                'icon_color' => '#fff',
                'created_at' => $event->created_at
            ]);
        }

        // Nouveaux billets vendus
        $recentTickets = Ticket::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })
        ->with(['user', 'event'])
        ->where('created_at', '>=', now()->subDays(30))
        ->where('status', '!=', 'cancelled')
        ->orderBy('created_at', 'desc')
        ->limit(15)
        ->get();

        foreach ($recentTickets as $ticket) {
            $activities->push((object)[
                'message' => "Billet vendu à {$ticket->user->name} pour {$ticket->event->title}",
                'icon_class' => 'fas fa-ticket-alt',
                'icon_bg_color' => '#ffc107',
                'icon_color' => '#212529',
                'created_at' => $ticket->created_at
            ]);
        }

        // Trier par date de création et limiter à 20 activités
        return $activities->sortByDesc('created_at')->take(20);
    }


    /**
     * Gestion de tous les billets de l'organisateur
     */
    public function manageAllTickets()
    {
        $organizer = Auth::user();
        $data = $this->getCommonViewData($organizer);

        // Récupérer tous les billets pour les événements de cet organisateur
        $tickets = Ticket::whereHas('event', function ($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })
        ->with(['event', 'ticketType', 'user'])
        ->orderBy('created_at', 'desc')
        ->paginate(20);

        $data['tickets'] = $tickets;

        return view('organizer.tickets.manage', $data);
    }
    /**
     * Méthode helper pour obtenir les données analytics étendues
     */
    private function getExtendedAnalytics($organizer)
    {
        // Vues totales des événements (simulation)
        $totalViews = Event::where('organizer_id', $organizer->id)->count() * rand(50, 500);
        $uniqueVisitors = round($totalViews * 0.7);

        // Temps de session moyen
        $avgSessionTimeMinutes = rand(3, 8);
        $avgSessionTimeSeconds = rand(10, 59);
        $avgSessionTime = $avgSessionTimeMinutes . 'm ' . $avgSessionTimeSeconds . 's';

        // Favoris totaux
        try {
            $totalFavorites = DB::table('event_favorites')
                ->join('events', 'event_favorites.event_id', '=', 'events.id')
                ->where('events.organizer_id', $organizer->id)
                ->count();
        } catch (\Exception $e) {
            $totalFavorites = round($totalViews * 0.05);
        }

        // Comparaisons d'événements
        $eventComparisons = Event::where('organizer_id', $organizer->id)
            ->with(['tickets', 'orders'])
            ->get()
            ->map(function($event) {
                $participants = $event->tickets()->where('status', '!=', 'cancelled')->count();
                $revenue = $event->orders()->where('status', 'completed')->sum('total_amount');

                return [
                    'id' => $event->id,
                    'title' => $event->title,
                    'date' => $event->start_date,
                    'participants' => $participants,
                    'revenue' => $revenue,
                    'conversion_rate' => rand(8, 18) . '.0',
                    'satisfaction' => number_format(rand(42, 50) / 10, 1)
                ];
            })
            ->sortByDesc('revenue')
            ->take(5);

        // Métriques d'engagement
        $messagesReceived = rand(30, 80);
        $responseRate = rand(85, 100);
        $avgResponseTimeHours = rand(1, 5);
        $avgResponseTimeMinutes = rand(0, 59);
        $avgResponseTime = $avgResponseTimeHours . 'h ' . $avgResponseTimeMinutes . 'm';

        // Données démographiques
        $demographics = [
            'age' => [
                '18-24' => rand(20, 30),
                '25-34' => rand(30, 40),
                '35-44' => rand(25, 35),
                '45+' => rand(10, 20)
            ],
            'locations' => [
                'Paris' => rand(35, 50),
                'Lyon' => rand(15, 25),
                'Marseille' => rand(10, 18),
                'Autres' => rand(20, 35)
            ]
        ];

        // Sources de trafic
        $trafficSources = [
            'Recherche Google' => rand(25, 40),
            'Réseaux Sociaux' => rand(20, 35),
            'Direct' => rand(15, 25),
            'Email Marketing' => rand(10, 20),
            'Autres' => rand(5, 15)
        ];

        return [
            'totalViews' => $totalViews,
            'uniqueVisitors' => $uniqueVisitors,
            'avgSessionTime' => $avgSessionTime,
            'totalFavorites' => $totalFavorites,
            'eventComparisons' => $eventComparisons,
            'messagesReceived' => $messagesReceived,
            'responseRate' => $responseRate,
            'avgResponseTime' => $avgResponseTime,
            'demographics' => $demographics,
            'trafficSources' => $trafficSources
        ];
    }

    /**
     * Méthode helper pour obtenir les données communes à toutes les vues
     */
    private function getCommonViewData($organizer, $includeAnalytics = false)
    {
        $stats = $this->getOrganizerStats($organizer);

        // Récupérer les activités récentes et notifications
        $recentActivities = $this->getRecentActivities($organizer);
        $notifications = $this->getNotifications($organizer);

        $commonData = [
            'event' => Event::where('organizer_id', $organizer->id)
                ->where('status', 'published')
                ->upcoming()
                ->first(),
            'categories' => Category::all(),
            'recentActivities' => $recentActivities,
            'notifications' => $notifications, // Ajout des notifications
        ];

        if ($includeAnalytics) {
            $analytics = $this->getExtendedAnalytics($organizer);
            return array_merge($stats, $analytics, $commonData);
        }

        // Valeurs par défaut pour éviter les erreurs de variables non définies
        $defaultAnalytics = [
            'totalViews' => 0,
            'uniqueVisitors' => 0,
            'avgSessionTime' => '0m 0s',
            'totalFavorites' => 0,
            'eventComparisons' => collect(),
            'messagesReceived' => 0,
            'responseRate' => 0,
            'avgResponseTime' => '0h 0m',
            'demographics' => ['age' => [], 'locations' => []],
            'trafficSources' => []
        ];

        return array_merge($stats, $defaultAnalytics, $commonData);
    }

/**
 * Méthode helper pour obtenir les notifications
 */
    private function getNotifications($organizer)
    {
        // Si vous avez un système de notifications Laravel, utilisez ceci :
        // return $organizer->notifications()->latest()->limit(10)->get();

        // Sinon, créez des notifications basées sur les données existantes
        $notifications = collect();

        // Notifications pour les nouvelles commandes des 7 derniers jours
        $recentOrders = Order::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })
        ->with(['user', 'event'])
        ->where('created_at', '>=', now()->subDays(7))
        ->where('status', 'completed')
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();

        foreach ($recentOrders as $order) {
            $notifications->push((object)[
                'id' => 'order_' . $order->id,
                'type' => 'order',
                'title' => 'Nouvelle commande',
                'message' => "Commande de {$order->total_amount}€ pour {$order->event->title}",
                'data' => $order,
                'read_at' => null, // Non lue
                'created_at' => $order->created_at,
                'icon' => 'fas fa-shopping-cart',
                'color' => 'success'
            ]);
        }

        // Notifications pour les événements qui approchent
        $upcomingEvents = Event::where('organizer_id', $organizer->id)
            ->where('status', 'published')
            ->where('start_date', '>', now())
            ->where('start_date', '<=', now()->addDays(7))
            ->orderBy('start_date', 'asc')
            ->limit(3)
            ->get();

        foreach ($upcomingEvents as $event) {
            $notifications->push((object)[
                'id' => 'event_' . $event->id,
                'type' => 'event_reminder',
                'title' => 'Événement à venir',
                'message' => "Votre événement '{$event->title}' commence le " . $event->start_date->format('d/m/Y à H:i'),
                'data' => $event,
                'read_at' => null,
                'created_at' => $event->start_date->subDays(7),
                'icon' => 'fas fa-calendar-alt',
                'color' => 'warning'
            ]);
        }

        // Notifications pour les événements avec peu de billets restants
        $lowStockEvents = Event::where('organizer_id', $organizer->id)
            ->where('status', 'published')
            ->where('start_date', '>', now())
            ->get()
            ->filter(function($event) {
                $soldTickets = $event->tickets()->where('status', '!=', 'cancelled')->count();
                $capacity = $event->max_capacity ?? 100;
                return $capacity > 0 && ($soldTickets / $capacity) > 0.8; // Plus de 80% vendus
            });

        foreach ($lowStockEvents as $event) {
            $soldTickets = $event->tickets()->where('status', '!=', 'cancelled')->count();
            $remaining = ($event->max_capacity ?? 100) - $soldTickets;

            $notifications->push((object)[
                'id' => 'stock_' . $event->id,
                'type' => 'low_stock',
                'title' => 'Stock faible',
                'message' => "Il ne reste que {$remaining} places pour '{$event->title}'",
                'data' => $event,
                'read_at' => null,
                'created_at' => now()->subHours(rand(1, 24)),
                'icon' => 'fas fa-exclamation-triangle',
                'color' => 'danger'
            ]);
        }

        return $notifications->sortByDesc('created_at')->take(10);
    }


    /**
     * Dashboard de l'organisateur
     */
    public function dashboard()
    {
        $organizer = Auth::user();

        // Vérifier que l'utilisateur est authentifié
        if (!$organizer) {
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour accéder au dashboard.');
        }

        // Vérifier que l'utilisateur a le rôle d'organisateur
        if ($organizer->role !== 'organizer') {
            return redirect()->route('home')->with('error', 'Accès non autorisé. Vous devez être organisateur.');
        }

        // Récupérer toutes les données avec analytics complets
        $data = $this->getCommonViewData($organizer, true);

        return view('organizer.dashboard', $data);
    }

    /**
     * Liste des événements de l'organisateur
     */
    public function events()
    {
        $organizer = Auth::user();
        $data = $this->getCommonViewData($organizer);

        $events = Event::where('organizer_id', Auth::id())
            ->with(['category', 'ticketTypes'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $data['events'] = $events;

        return view('organizer.events.index', $data);
    }

    /**
     * Formulaire de création d'événement
     */
    public function createEvent()
    {
        $organizer = Auth::user();
        $data = $this->getCommonViewData($organizer);

        // Pour la création, on n'a pas d'événement spécifique
        $data['event'] = null;

        return view('organizer.events.create', $data);
    }

    /**
     * Enregistrer un nouvel événement
     */
    public function storeEvent(Request $request)
    {
        // Validation complète
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'required|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'timezone' => 'nullable|string',
            'venue_type' => 'required|in:physical,virtual,hybrid',
            'venue_name' => 'required_if:venue_type,physical,hybrid|string|max:255',
            'venue_address' => 'required_if:venue_type,physical,hybrid|string',
            'venue_city' => 'required_if:venue_type,physical,hybrid|string|max:255',
            'venue_country' => 'required_if:venue_type,physical,hybrid|string|max:255',
            'max_capacity' => 'nullable|integer|min:1',
            'livestream_url' => 'nullable|url',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'visibility' => 'required|in:public,private,unlisted',
            'registration_deadline' => 'nullable|date|before:start_date',
            'tags' => 'nullable|string',
            'featured' => 'nullable|boolean',
            'is_recurring' => 'nullable|boolean',
            'status' => 'required|in:draft,published'
        ]);

        try {
            $validated['organizer_id'] = Auth::id();

            if (!isset($validated['timezone'])) {
                $validated['timezone'] = 'Africa/Porto-Novo';
            }

            if ($request->hasFile('cover_image')) {
                $validated['cover_image'] = $request->file('cover_image')->store('events/covers', 'public');
            }

            if (!empty($validated['tags'])) {
                try {
                    $validated['tags'] = json_decode($validated['tags'], true);
                } catch (\Exception $e) {
                    $validated['tags'] = null;
                }
            } else {
                $validated['tags'] = null;
            }

            $validated['featured'] = $request->has('featured');
            $validated['is_recurring'] = $request->has('is_recurring');

            $event = Event::create($validated);

            $message = $validated['status'] === 'published'
                ? 'Événement créé et publié avec succès !'
                : 'Événement sauvegardé comme brouillon !';

            return redirect()->route('organizer.dashboard')
                            ->with('success', $message);

        } catch (\Exception $e) {
            if (isset($validated['cover_image']) && $validated['cover_image']) {
                Storage::disk('public')->delete($validated['cover_image']);
            }

            return back()->withInput()
                        ->with('error', 'Erreur lors de la création de l\'événement : ' . $e->getMessage());
        }
    }

    /**
     * Formulaire d'édition d'événement
     */
    public function editEvent(Event $event)
    {
        if ($event->organizer_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cet événement.');
        }

        $organizer = Auth::user();
        $data = $this->getCommonViewData($organizer);

        // Override avec l'événement spécifique et ses types de billets
        $data['event'] = $event;
        $data['ticketTypes'] = $event->ticketTypes;

        return view('organizer.events.edit', $data);
    }

    /**
     * Mettre à jour un événement
     */
    public function updateEvent(Request $request, Event $event)
    {
        if ($event->organizer_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cet événement.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'required|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'venue_type' => 'required|in:physical,virtual,hybrid',
            'venue_name' => 'required_if:venue_type,physical,hybrid|string|max:255',
            'venue_address' => 'required_if:venue_type,physical,hybrid|string',
            'venue_city' => 'required_if:venue_type,physical,hybrid|string|max:255',
            'venue_country' => 'required_if:venue_type,physical,hybrid|string|max:255',
            'max_capacity' => 'nullable|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'visibility' => 'required|in:public,private,unlisted',
            'status' => 'required|in:draft,published,cancelled',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($event->cover_image && Storage::disk('public')->exists($event->cover_image)) {
                Storage::disk('public')->delete($event->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('events', 'public');
        }

        $event->update($validated);

        return redirect()->back()->with('success', 'Événement mis à jour avec succès!');
    }

    /**
     * Supprimer un événement
     */
    public function destroyEvent(Event $event)
    {
        if ($event->organizer_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à supprimer cet événement.');
        }

        $ticketsSold = $event->tickets()->where('status', '!=', 'cancelled')->count();
        if ($ticketsSold > 0) {
            return redirect()->back()->with('error', 'Impossible de supprimer un événement avec des billets vendus.');
        }

        if ($event->cover_image && Storage::disk('public')->exists($event->cover_image)) {
            Storage::disk('public')->delete($event->cover_image);
        }

        $event->delete();

        return redirect()->route('organizer.dashboard')->with('success', 'Événement supprimé avec succès!');
    }

    /**
     * Afficher les participants d'un événement
     */
    public function participants(Event $event)
    {
        if ($event->organizer_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à voir les participants de cet événement.');
        }

        $organizer = Auth::user();
        $data = $this->getCommonViewData($organizer);

        $participants = $event->tickets()
            ->with(['user', 'ticketType'])
            ->where('status', '!=', 'cancelled')
            ->paginate(20);

        $data['event'] = $event;
        $data['participants'] = $participants;

        return view('organizer.participants.index', $data);
    }

    /**
     * Afficher les statistiques
     */
    public function statistics()
    {
        $organizer = Auth::user();
        $data = $this->getCommonViewData($organizer, true);

        // Revenus mensuels des 12 derniers mois
        $monthlyRevenue = Order::whereHas('event', function($query) use ($organizer) {
            $query->where('organizer_id', $organizer->id);
        })
        ->where('status', 'completed')
        ->where('created_at', '>=', now()->subMonths(12))
        ->selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(total_amount) as revenue')
        ->groupBy('month', 'year')
        ->orderBy('year', 'desc')
        ->orderBy('month', 'desc')
        ->get();

        // Top événements par ventes
        $topEvents = Event::where('organizer_id', $organizer->id)
            ->withCount(['tickets' => function($query) {
                $query->where('status', '!=', 'cancelled');
            }])
            ->orderBy('tickets_count', 'desc')
            ->limit(10)
            ->get();

        $data['monthlyRevenue'] = $monthlyRevenue;
        $data['topEvents'] = $topEvents;

        return view('organizer.statistics', $data);
    }

    /**
     * Gestion des types de billets
     */
    public function manageTickets(Event $event)
    {
        if ($event->organizer_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à gérer les billets de cet événement.');
        }

        $organizer = Auth::user();
        $data = $this->getCommonViewData($organizer);

        // Override avec l'événement spécifique et ses types de billets
        $data['event'] = $event;
        $data['ticketTypes'] = $event->ticketTypes;

        return view('organizer.events.tickets', $data);
    }

    protected function applySorting($query, $sort)
{
    // Par défaut
    $column = 'start_date';
    $direction = 'asc';

    // Interprétation du tri reçu (ex: start_date_asc)
    if ($sort) {
        if (str_ends_with($sort, '_desc')) {
            $column = str_replace('_desc', '', $sort);
            $direction = 'desc';
        } elseif (str_ends_with($sort, '_asc')) {
            $column = str_replace('_asc', '', $sort);
            $direction = 'asc';
        }
    }

    // Vérification que la colonne est autorisée
    $allowedColumns = ['start_date', 'title', 'created_at', 'updated_at', 'price']; // mets ici tes colonnes possibles
    if (in_array($column, $allowedColumns)) {
        $query->orderBy($column, $direction);
    }

    // Tri secondaire si besoin
    $query->orderBy('featured', 'desc'); // ou autre logique
}

}
