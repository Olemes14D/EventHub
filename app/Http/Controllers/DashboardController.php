<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Category;
use App\Models\EventView;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Rediriger vers le bon dashboard selon le rôle
     */
    public function index()
    {
        $user = Auth::user();

        switch ($user->role) {
            case 'admin':
                return $this->adminDashboard();
            case 'organizer':
                return $this->organizerDashboard();
            case 'participant':
                return $this->participantDashboard();
            default:
                return redirect()->route('home');
        }
    }

    /**
     * Dashboard Participant
     */
    public function participantDashboard()
    {
        $user = Auth::user();

        // Mes prochains événements
        $upcomingEvents = Ticket::with(['event', 'ticketType'])
            ->where('user_id', $user->id)
            ->where('status', 'valid')
            ->whereHas('event', function ($query) {
                $query->where('start_date', '>', now())
                      ->where('status', '!=', 'cancelled');
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Mes événements passés récents
        $pastEvents = Ticket::with(['event', 'ticketType'])
            ->where('user_id', $user->id)
            ->whereHas('event', function ($query) {
                $query->where('end_date', '<', now());
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Mes événements favoris à venir
        $favoriteEvents = $user->favoriteEvents()
            ->with(['category', 'organizer'])
            ->where('start_date', '>', now())
            ->where('status', 'published')
            ->orderBy('start_date', 'asc')
            ->limit(4)
            ->get();

        // Statistiques personnelles
        $stats = [
            'total_tickets' => Ticket::where('user_id', $user->id)->count(),
            'upcoming_events' => $upcomingEvents->count(),
            'past_events' => $pastEvents->count(),
            'favorite_events' => $user->favoriteEvents()->count(),
            'total_spent' => Order::where('user_id', $user->id)
                ->where('status', 'completed')
                ->sum('total_amount'),
            'loyalty_points' => $user->loyaltyPoints()->sum('points')
        ];

        // Commandes récentes
        $recentOrders = Order::with(['event'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Recommandations basées sur l'historique
        $recommendations = $this->getEventRecommendations($user);

        return view('participants.dashboard', compact(
            'upcomingEvents',
            'pastEvents',
            'favoriteEvents',
            'stats',
            'recentOrders',
            'recommendations'
        ));
    }

    /**
     * Dashboard Organisateur
     */
    public function organizerDashboard()
    {
        $user = Auth::user();

        // Mes événements
        $myEvents = Event::where('organizer_id', $user->id)
            ->orderBy('start_date', 'desc')
            ->limit(5)
            ->get();

        // Événements à venir
        $upcomingEvents = Event::where('organizer_id', $user->id)
            ->where('start_date', '>', now())
            ->where('status', '!=', 'cancelled')
            ->orderBy('start_date', 'asc')
            ->get();

        // Statistiques générales
        $totalEvents = Event::where('organizer_id', $user->id)->count();
        $publishedEvents = Event::where('organizer_id', $user->id)
            ->where('status', 'published')
            ->count();
        $draftEvents = Event::where('organizer_id', $user->id)
            ->where('status', 'draft')
            ->count();

        // Statistiques de ventes
        $salesStats = $this->getOrganizerSalesStats($user->id);

        // Événements les plus populaires
        $popularEvents = Event::with('eventViews')
            ->where('organizer_id', $user->id)
            ->withCount('eventViews')
            ->orderBy('event_views_count', 'desc')
            ->limit(5)
            ->get();

        // Revenus par mois (12 derniers mois)
        $monthlyRevenue = $this->getMonthlyRevenue($user->id);

        // Dernières commandes
        $recentOrders = Order::with(['event', 'user'])
            ->whereHas('event', function ($query) use ($user) {
                $query->where('organizer_id', $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Événements nécessitant une attention
        $eventsNeedingAttention = Event::where('organizer_id', $user->id)
            ->where('status', 'published')
            ->where(function ($query) {
                $query->where('start_date', '<=', now()->addDays(7)) // Événements dans 7 jours
                      ->orWhere('registration_deadline', '<=', now()->addDays(3)) // Deadline dans 3 jours
                      ->orWhereRaw('(
                          SELECT COUNT(*) FROM tickets
                          WHERE tickets.event_id = events.id AND tickets.status = "valid"
                      ) = 0'); // Aucun billet vendu
            })
            ->limit(5)
            ->get();

        // Notifications récentes
        $notifications = $user->notifications()
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $stats = [
            'total_events' => $totalEvents,
            'published_events' => $publishedEvents,
            'draft_events' => $draftEvents,
            'total_revenue' => $salesStats['total_revenue'],
            'total_tickets_sold' => $salesStats['total_tickets_sold'],
            'total_participants' => $salesStats['total_participants'],
            'avg_ticket_price' => $salesStats['avg_ticket_price'],
            'events_this_month' => Event::where('organizer_id', $user->id)
                ->whereMonth('created_at', now()->month)
                ->count()
        ];

        return view('organizer.dashboard', compact(
            'myEvents',
            'upcomingEvents',
            'stats',
            'popularEvents',
            'monthlyRevenue',
            'recentOrders',
            'eventsNeedingAttention',
            'notifications'
        ));
    }

    /**
     * Dashboard Administrateur
     */
    public function adminDashboard()
    {
        // Statistiques globales
        $totalUsers = User::count();
        $totalEvents = Event::count();
        $totalOrders = Order::where('status', 'completed')->count();
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');

        // Statistiques par période
        $thisMonth = [
            'users' => User::whereMonth('created_at', now()->month)->count(),
            'events' => Event::whereMonth('created_at', now()->month)->count(),
            'orders' => Order::where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->count(),
            'revenue' => Order::where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->sum('total_amount')
        ];

        $lastMonth = [
            'users' => User::whereMonth('created_at', now()->subMonth()->month)->count(),
            'events' => Event::whereMonth('created_at', now()->subMonth()->month)->count(),
            'orders' => Order::where('status', 'completed')
                ->whereMonth('created_at', now()->subMonth()->month)
                ->count(),
            'revenue' => Order::where('status', 'completed')
                ->whereMonth('created_at', now()->subMonth()->month)
                ->sum('total_amount')
        ];

        // Croissance
        $growth = [
            'users' => $this->calculateGrowth($thisMonth['users'], $lastMonth['users']),
            'events' => $this->calculateGrowth($thisMonth['events'], $lastMonth['events']),
            'orders' => $this->calculateGrowth($thisMonth['orders'], $lastMonth['orders']),
            'revenue' => $this->calculateGrowth($thisMonth['revenue'], $lastMonth['revenue'])
        ];

        // Événements récents nécessitant une modération
        $eventsToModerate = Event::where('status', 'published')
            ->where('created_at', '>', now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Utilisateurs récents
        $recentUsers = User::orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Rapports non traités
        $pendingReports = Report::where('status', 'pending')
            ->with(['reporter'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Top organisateurs
        $topOrganizers = User::where('role', 'organizer')
            ->withCount(['organizedEvents as published_events_count' => function ($query) {
                $query->where('status', 'published');
            }])
            ->with(['organizedEvents' => function ($query) {
                $query->select('organizer_id')
                      ->selectRaw('SUM((SELECT SUM(total_amount) FROM orders WHERE orders.event_id = events.id AND orders.status = "completed")) as total_revenue')
                      ->groupBy('organizer_id');
            }])
            ->orderBy('published_events_count', 'desc')
            ->limit(5)
            ->get();

        // Catégories les plus populaires
        $popularCategories = Category::withCount(['events as published_events_count' => function ($query) {
            $query->where('status', 'published');
        }])
        ->orderBy('published_events_count', 'desc')
        ->limit(5)
        ->get();

        // Revenus par mois (12 derniers mois)
        $monthlyStats = $this->getAdminMonthlyStats();

        // Événements les plus vus
        $mostViewedEvents = Event::with('organizer')
            ->withCount('eventViews')
            ->where('status', 'published')
            ->orderBy('event_views_count', 'desc')
            ->limit(5)
            ->get();

        $stats = [
            'total_users' => $totalUsers,
            'total_events' => $totalEvents,
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'this_month' => $thisMonth,
            'growth' => $growth,
            'active_users' => User::where('status', 'active')->count(),
            'suspended_users' => User::where('status', 'suspended')->count(),
            'pending_reports' => $pendingReports->count()
        ];

        return view('admin.dashboard', compact(
            'stats',
            'eventsToModerate',
            'recentUsers',
            'pendingReports',
            'topOrganizers',
            'popularCategories',
            'monthlyStats',
            'mostViewedEvents'
        ));
    }

    /**
     * Obtenir les statistiques de ventes d'un organisateur
     */
    private function getOrganizerSalesStats($organizerId)
    {
        $events = Event::where('organizer_id', $organizerId)->pluck('id');

        $totalRevenue = Order::whereIn('event_id', $events)
            ->where('status', 'completed')
            ->sum('total_amount');

        $totalTicketsSold = Ticket::whereIn('event_id', $events)
            ->where('status', 'valid')
            ->count();

        $totalParticipants = Ticket::whereIn('event_id', $events)
            ->where('status', 'valid')
            ->distinct('user_id')
            ->count('user_id');

        $avgTicketPrice = $totalTicketsSold > 0 ? $totalRevenue / $totalTicketsSold : 0;

        return [
            'total_revenue' => $totalRevenue,
            'total_tickets_sold' => $totalTicketsSold,
            'total_participants' => $totalParticipants,
            'avg_ticket_price' => $avgTicketPrice
        ];
    }

    /**
     * Obtenir les revenus mensuels d'un organisateur
     */
    private function getMonthlyRevenue($organizerId)
    {
        return Order::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, SUM(total_amount) as revenue')
            ->whereHas('event', function ($query) use ($organizerId) {
                $query->where('organizer_id', $organizerId);
            })
            ->where('status', 'completed')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();
    }

    /**
     * Obtenir les statistiques mensuelles admin
     */
    private function getAdminMonthlyStats()
    {
        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = [
                'month' => $date->format('M Y'),
                'users' => User::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'events' => Event::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->count(),
                'revenue' => Order::where('status', 'completed')
                    ->whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)
                    ->sum('total_amount')
            ];
        }
        return $months;
    }

    /**
     * Obtenir des recommandations d'événements pour un utilisateur
     */
    private function getEventRecommendations($user)
    {
        // Basé sur les catégories des événements auxquels l'utilisateur a participé
        $userCategories = $user->tickets()
            ->with('event.category')
            ->get()
            ->pluck('event.category.id')
            ->unique()
            ->filter();

        if ($userCategories->isEmpty()) {
            // Si pas d'historique, recommander les événements populaires
            return Event::with(['category', 'organizer'])
                ->where('status', 'published')
                ->where('visibility', 'public')
                ->where('start_date', '>', now())
                ->withCount('eventViews')
                ->orderBy('event_views_count', 'desc')
                ->limit(4)
                ->get();
        }

        return Event::with(['category', 'organizer'])
            ->whereIn('category_id', $userCategories)
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->where('start_date', '>', now())
            ->whereNotExists(function ($query) use ($user) {
                $query->select(DB::raw(1))
                      ->from('tickets')
                      ->whereRaw('tickets.event_id = events.id')
                      ->where('tickets.user_id', $user->id);
            })
            ->orderBy('start_date', 'asc')
            ->limit(4)
            ->get();
    }

    /**
     * Calculer le pourcentage de croissance
     */
    private function calculateGrowth($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }

    /**
     * API pour obtenir des données en temps réel
     */
    public function getRealtimeStats()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return response()->json([
                'total_users_today' => User::whereDate('created_at', today())->count(),
                'total_orders_today' => Order::where('status', 'completed')
                    ->whereDate('created_at', today())
                    ->count(),
                'revenue_today' => Order::where('status', 'completed')
                    ->whereDate('created_at', today())
                    ->sum('total_amount'),
                'events_created_today' => Event::whereDate('created_at', today())->count()
            ]);
        }

        if ($user->role === 'organizer') {
            return response()->json([
                'tickets_sold_today' => Ticket::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })
                ->whereDate('created_at', today())
                ->count(),
                'revenue_today' => Order::whereHas('event', function ($query) use ($user) {
                    $query->where('organizer_id', $user->id);
                })
                ->where('status', 'completed')
                ->whereDate('created_at', today())
                ->sum('total_amount')
            ]);
        }

        return response()->json(['error' => 'Unauthorized'], 403);
    }
}
