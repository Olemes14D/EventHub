<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Event;
use App\Models\Order;
use App\Models\Report;
use App\Models\Ticket;
use App\Models\KycRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard
     */
    public function index()
    {
        $user = auth()->user();

        // Get key metrics for dashboard
        $metrics = $this->getDashboardMetrics();

        // Get recent events
        $recentEvents = Event::with(['organizer', 'category'])
            ->latest()
            ->take(10)
            ->get();

        // Get recent users
        $recentUsers = User::latest()
            ->take(10)
            ->get();

        // Get pending events for moderation
        $pendingEvents = Event::where('status', 'draft')
            ->with(['organizer'])
            ->take(5)
            ->get();

        $totalUsers = $metrics['totalUsers'];
        $activeEvents = $metrics['activeEvents'];
        $pendingKyc = $metrics['pendingKyc'];
        $monthlyRevenue = $metrics['revenueThisMonth'];
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        $kycRequests = KycRequest::with('user')  // charger la relation user pour afficher nom/email
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
        $events = Event::orderBy('created_at', 'desc')->paginate(10);

        $orders = Order::with(['user', 'event'])->orderBy('created_at', 'desc')->paginate(10);
        $reports = Report::with('reporter')->latest()->paginate(10);
        $topOrganizers = User::withCount('events')
                        ->orderBy('events_count', 'desc')
                        ->take(5)
                        ->get();
        return view('admin.dashboard', compact(
            'user',
            'totalUsers',
            'activeEvents',
            'pendingKyc',
            'metrics',
            'recentEvents',
            'recentUsers',
            'pendingEvents',
            'monthlyRevenue',
            'users',
            'kycRequests',
            'events',
            'orders',
            'reports',
            'topOrganizers'
        ));
    }

    /**
     * Get dashboard statistics
     */
    public function statistics()
    {
        $stats = [
            'users' => $this->getUserStatistics(),
            'events' => $this->getEventStatistics(),
            'revenue' => $this->getRevenueStatistics(),
            'tickets' => $this->getTicketStatistics(),
        ];

        return response()->json($stats);
    }

    /**
     * Get key dashboard metrics
     */
    private function getDashboardMetrics()
{
    // Métriques de base
    $totalUsers = User::count();
    $totalEvents = Event::count();
    $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
    $totalTickets = Ticket::count();

    // Métriques pour le mois actuel
    $currentMonth = Carbon::now()->startOfMonth();
    $newUsersThisMonth = User::where('created_at', '>=', $currentMonth)->count();
    $newEventsThisMonth = Event::where('created_at', '>=', $currentMonth)->count();
    $revenueThisMonth = Order::where('status', 'completed')
        ->where('created_at', '>=', $currentMonth)
        ->sum('total_amount');

    // Métriques pour le mois précédent (pour comparaison)
    $previousMonth = Carbon::now()->subMonth()->startOfMonth();
    $previousMonthEnd = Carbon::now()->subMonth()->endOfMonth();

    $newUsersPreviousMonth = User::whereBetween('created_at', [$previousMonth, $previousMonthEnd])->count();
    $newEventsPreviousMonth = Event::whereBetween('created_at', [$previousMonth, $previousMonthEnd])->count();
    $revenuePreviousMonth = Order::where('status', 'completed')
        ->whereBetween('created_at', [$previousMonth, $previousMonthEnd])
        ->sum('total_amount');

    // Revenus mensuels pour les graphiques (12 derniers mois)
    $monthlyRevenue = Order::select(
        DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
        DB::raw('sum(total_amount) as revenue')
    )
        ->where('status', 'completed')
        ->where('created_at', '>=', Carbon::now()->subMonths(12))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

    // Données récentes
    $recentEvents = Event::with(['organizer', 'category'])->latest()->take(10)->get();
    $recentUsers = User::latest()->take(10)->get();
    $pendingEvents = Event::where('status', 'draft')->with(['organizer'])->take(5)->get();

    return [
        'totalUsers' => $totalUsers,
        'totalEvents' => $totalEvents,
        'totalRevenue' => $totalRevenue,
        'totalTickets' => $totalTickets,
        'activeEvents' => Event::where('status', 'active')->count(), // Ajustez selon votre logique
        'pendingKyc' => User::where('kyc_status', 'pending')->count(),
        'newUsersThisMonth' => $newUsersThisMonth,
        'newEventsThisMonth' => $newEventsThisMonth,
        'revenueThisMonth' => $revenueThisMonth,
        'monthlyRevenue' => $monthlyRevenue,
        'userGrowth' => $this->calculateGrowthPercentage($newUsersThisMonth, $newUsersPreviousMonth),
        'eventGrowth' => $this->calculateGrowthPercentage($newEventsThisMonth, $newEventsPreviousMonth),
        'revenueGrowth' => $this->calculateGrowthPercentage($revenueThisMonth, $revenuePreviousMonth),
        'recentEvents' => $recentEvents,
        'recentUsers' => $recentUsers,
        'pendingEvents' => $pendingEvents,
    ];
}

    /**
     * Get user statistics
     */
    private function getUserStatistics()
    {
        return [
            'total' => User::count(),
            'by_role' => User::select('role', DB::raw('count(*) as count'))
                ->groupBy('role')
                ->pluck('count', 'role'),
            'active' => User::where('status', 'active')->count(),
            'inactive' => User::where('status', 'inactive')->count(),
            'suspended' => User::where('status', 'suspended')->count(),
            'monthly_registrations' => User::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('count(*) as count')
            )
                ->where('created_at', '>=', Carbon::now()->subMonths(12))
                ->groupBy('month')
                ->orderBy('month')
                ->get()
        ];
    }

    /**
     * Get event statistics
     */
    private function getEventStatistics()
    {
        return [
            'total' => Event::count(),
            'by_status' => Event::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->pluck('count', 'status'),
            'by_category' => Event::join('categories', 'events.category_id', '=', 'categories.id')
                ->select('categories.name', DB::raw('count(*) as count'))
                ->groupBy('categories.name')
                ->pluck('count', 'name'),
            'upcoming' => Event::where('start_date', '>', Carbon::now())->count(),
            'ongoing' => Event::where('start_date', '<=', Carbon::now())
                ->where('end_date', '>=', Carbon::now())
                ->count(),
            'completed' => Event::where('end_date', '<', Carbon::now())->count(),
        ];
    }

    /**
     * Get revenue statistics
     */
    private function getRevenueStatistics()
    {
        return [
            'total' => Order::where('status', 'completed')->sum('total_amount'),
            'this_month' => Order::where('status', 'completed')
                ->where('created_at', '>=', Carbon::now()->startOfMonth())
                ->sum('total_amount'),
            'this_year' => Order::where('status', 'completed')
                ->where('created_at', '>=', Carbon::now()->startOfYear())
                ->sum('total_amount'),
            'monthly_revenue' => Order::select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('sum(total_amount) as revenue')
            )
                ->where('status', 'completed')
                ->where('created_at', '>=', Carbon::now()->subMonths(12))
                ->groupBy('month')
                ->orderBy('month')
                ->get()
        ];
    }

    /**
     * Get ticket statistics
     */
    private function getTicketStatistics()
    {
        return [
            'total_sold' => Ticket::count(),
            'total_used' => Ticket::where('status', 'used')->count(),
            'total_valid' => Ticket::where('status', 'valid')->count(),
            'total_cancelled' => Ticket::where('status', 'cancelled')->count(),
        ];
    }

    /**
     * Calculate growth percentage
     */
    private function calculateGrowthPercentage($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }

        return round((($current - $previous) / $previous) * 100, 2);
    }
}
