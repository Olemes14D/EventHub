<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = $this->getDashboardStats();
        $recent_events = $this->getRecentEvents();
        $recent_activities = $this->getRecentActivities();

        return view('admin.dashboard', compact('stats', 'recent_events', 'recent_activities'));
    }

    private function getDashboardStats()
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        $totalUsers = User::count();
        $lastMonthUsers = User::where('created_at', '<', $currentMonth)->count();
        $usersGrowth = $lastMonthUsers > 0 ? round((($totalUsers - $lastMonthUsers) / $lastMonthUsers) * 100, 1) : 0;

        $activeEvents = Event::where('status', 'published')
            ->where('end_date', '>', Carbon::now())
            ->count();

        $newEventsWeek = Event::where('created_at', '>=', Carbon::now()->subWeek())->count();

        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        $lastMonthRevenue = Order::where('status', 'completed')
            ->where('created_at', '<', $currentMonth)
            ->sum('total_amount');
        $revenueGrowth = $lastMonthRevenue > 0 ? round((($totalRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1) : 0;

        $ticketsSold = Ticket::where('status', 'valid')->count();
        $lastMonthTickets = Ticket::where('status', 'valid')
            ->where('created_at', '<', $currentMonth)
            ->count();
        $ticketsGrowth = $lastMonthTickets > 0 ? round((($ticketsSold - $lastMonthTickets) / $lastMonthTickets) * 100, 1) : 0;

        return [
            'total_users' => $totalUsers,
            'users_growth' => $usersGrowth,
            'active_events' => $activeEvents,
            'new_events_week' => $newEventsWeek,
            'total_revenue' => $totalRevenue,
            'revenue_growth' => $revenueGrowth,
            'tickets_sold' => $ticketsSold,
            'tickets_growth' => $ticketsGrowth,
        ];
    }

    private function getRecentEvents()
    {
        return Event::with('organizer')
            ->latest()
            ->take(10)
            ->get();
    }

    private function getRecentActivities()
    {
        // Simuler des activités récentes
        // En réalité, vous auriez une table d'activités ou logs
        return [
            [
                'title' => 'Nouvel utilisateur inscrit',
                'description' => 'Sophie Durand s\'est inscrite',
                'time' => 'Il y a 2 heures',
                'icon' => '👤',
                'color' => '#667eea'
            ],
            [
                'title' => 'Événement publié',
                'description' => '"Exposition d\'Art Moderne" a été approuvé',
                'time' => 'Il y a 4 heures',
                'icon' => '🎫',
                'color' => '#f6ad55'
            ],
            // Ajoutez d'autres activités...
        ];
    }
}
