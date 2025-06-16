<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatisticController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (Auth::user()->role !== 'organizer') {
                abort(403, 'Accès refusé');
            }
            return $next($request);
        });
    }

    /**
     * Afficher la page des statistiques principales
     */
    public function index()
    {
        $organizerId = Auth::id();

        // Statistiques générales
        $stats = $this->getGeneralStats($organizerId);

        // Données pour les graphiques
        $salesData = $this->getSalesChartData($organizerId);
        $eventsByCategory = $this->getEventsByCategory($organizerId);
        $participantsEvolution = $this->getParticipantsEvolution($organizerId);

        // Événements les plus populaires
        $topEvents = $this->getTopEvents($organizerId);

        return view('organizer.statistics.index', compact(
            'stats',
            'salesData',
            'eventsByCategory',
            'participantsEvolution',
            'topEvents'
        ));
    }

    /**
     * Obtenir les statistiques générales
     */
    private function getGeneralStats($organizerId)
    {
        $now = Carbon::now();
        $lastMonth = $now->copy()->subMonth();

        // Événements
        $totalEvents = DB::table('events')
            ->where('organizer_id', $organizerId)
            ->count();

        $activeEvents = DB::table('events')
            ->where('organizer_id', $organizerId)
            ->where('status', 'published')
            ->where('end_date', '>', $now)
            ->count();

        $eventsThisMonth = DB::table('events')
            ->where('organizer_id', $organizerId)
            ->where('created_at', '>=', $lastMonth)
            ->count();

        // Billets vendus
        $totalTickets = DB::table('tickets')
            ->join('events', 'tickets.event_id', '=', 'events.id')
            ->where('events.organizer_id', $organizerId)
            ->where('tickets.status', '!=', 'cancelled')
            ->count();

        $ticketsThisMonth = DB::table('tickets')
            ->join('events', 'tickets.event_id', '=', 'events.id')
            ->where('events.organizer_id', $organizerId)
            ->where('tickets.status', '!=', 'cancelled')
            ->where('tickets.created_at', '>=', $lastMonth)
            ->count();

        // Revenus
        $totalRevenue = DB::table('orders')
            ->join('events', 'orders.event_id', '=', 'events.id')
            ->where('events.organizer_id', $organizerId)
            ->where('orders.status', 'completed')
            ->sum('orders.total_amount');

        $revenueThisMonth = DB::table('orders')
            ->join('events', 'orders.event_id', '=', 'events.id')
            ->where('events.organizer_id', $organizerId)
            ->where('orders.status', 'completed')
            ->where('orders.created_at', '>=', $lastMonth)
            ->sum('orders.total_amount');

        // Participants uniques
        $totalParticipants = DB::table('tickets')
            ->join('events', 'tickets.event_id', '=', 'events.id')
            ->where('events.organizer_id', $organizerId)
            ->where('tickets.status', '!=', 'cancelled')
            ->distinct('tickets.user_id')
            ->count('tickets.user_id');

        $participantsThisMonth = DB::table('tickets')
            ->join('events', 'tickets.event_id', '=', 'events.id')
            ->where('events.organizer_id', $organizerId)
            ->where('tickets.status', '!=', 'cancelled')
            ->where('tickets.created_at', '>=', $lastMonth)
            ->distinct('tickets.user_id')
            ->count('tickets.user_id');

        return [
            'total_events' => $totalEvents,
            'active_events' => $activeEvents,
            'events_this_month' => $eventsThisMonth,
            'total_tickets' => $totalTickets,
            'tickets_this_month' => $ticketsThisMonth,
            'total_revenue' => $totalRevenue,
            'revenue_this_month' => $revenueThisMonth,
            'total_participants' => $totalParticipants,
            'participants_this_month' => $participantsThisMonth,
        ];
    }

    /**
     * Obtenir les données pour le graphique des ventes
     */
    private function getSalesChartData($organizerId, $days = 30)
    {
        $endDate = Carbon::now();
        $startDate = $endDate->copy()->subDays($days);

        $salesData = DB::table('tickets')
            ->join('events', 'tickets.event_id', '=', 'events.id')
            ->where('events.organizer_id', $organizerId)
            ->where('tickets.status', '!=', 'cancelled')
            ->where('tickets.created_at', '>=', $startDate)
            ->select(
                DB::raw('DATE(tickets.created_at) as date'),
                DB::raw('COUNT(*) as tickets_sold'),
                DB::raw('SUM(tickets.price_paid) as revenue')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Remplir les jours manquants avec des zéros
        $labels = [];
        $ticketsData = [];
        $revenueData = [];

        for ($date = $startDate->copy(); $date <= $endDate; $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            $labels[] = $date->format('d/m');

            $dayData = $salesData->firstWhere('date', $dateStr);
            $ticketsData[] = $dayData ? $dayData->tickets_sold : 0;
            $revenueData[] = $dayData ? $dayData->revenue : 0;
        }

        return [
            'labels' => $labels,
            'tickets' => $ticketsData,
            'revenue' => $revenueData
        ];
    }

    /**
     * Obtenir la répartition des événements par catégorie
     */
    private function getEventsByCategory($organizerId)
    {
        return DB::table('events')
            ->join('categories', 'events.category_id', '=', 'categories.id')
            ->where('events.organizer_id', $organizerId)
            ->select(
                'categories.name as category',
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('count', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Obtenir l'évolution du nombre de participants
     */
    private function getParticipantsEvolution($organizerId, $months = 6)
    {
        $startDate = Carbon::now()->subMonths($months);

        $data = DB::table('tickets')
            ->join('events', 'tickets.event_id', '=', 'events.id')
            ->where('events.organizer_id', $organizerId)
            ->where('tickets.status', '!=', 'cancelled')
            ->where('tickets.created_at', '>=', $startDate)
            ->select(
                DB::raw('YEAR(tickets.created_at) as year'),
                DB::raw('MONTH(tickets.created_at) as month'),
                DB::raw('COUNT(DISTINCT tickets.user_id) as participants')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $labels = [];
        $participants = [];

        for ($date = $startDate->copy(); $date <= Carbon::now(); $date->addMonth()) {
            $labels[] = $date->format('M Y');

            $monthData = $data->first(function ($item) use ($date) {
                return $item->year == $date->year && $item->month == $date->month;
            });

            $participants[] = $monthData ? $monthData->participants : 0;
        }

        return [
            'labels' => $labels,
            'data' => $participants
        ];
    }

    /**
     * Obtenir les événements les plus populaires
     */
    private function getTopEvents($organizerId, $limit = 5)
    {
        return DB::table('events')
            ->where('organizer_id', $organizerId)
            ->leftJoin('tickets', 'events.id', '=', 'tickets.event_id')
            ->select(
                'events.id',
                'events.title',
                'events.start_date',
                'events.status',
                DB::raw('COUNT(tickets.id) as tickets_sold'),
                DB::raw('SUM(tickets.price_paid) as revenue')
            )
            ->where('tickets.status', '!=', 'cancelled')
            ->groupBy('events.id', 'events.title', 'events.start_date', 'events.status')
            ->orderBy('tickets_sold', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Obtenir les statistiques détaillées d'un événement
     */
    public function eventDetails($eventId)
    {
        $organizerId = Auth::id();

        // Vérifier que l'événement appartient à l'organisateur
        $event = DB::table('events')
            ->where('id', $eventId)
            ->where('organizer_id', $organizerId)
            ->first();

        if (!$event) {
            abort(404, 'Événement non trouvé');
        }

        // Statistiques de l'événement
        $stats = $this->getEventStats($eventId);

        // Données pour les graphiques
        $salesEvolution = $this->getEventSalesEvolution($eventId);
        $ticketTypes = $this->getTicketTypesStats($eventId);

        return view('organizer.statistics.event-details', compact(
            'event',
            'stats',
            'salesEvolution',
            'ticketTypes'
        ));
    }

    /**
     * Obtenir les statistiques d'un événement spécifique
     */
    private function getEventStats($eventId)
    {
        $totalTickets = DB::table('tickets')
            ->where('event_id', $eventId)
            ->where('status', '!=', 'cancelled')
            ->count();

        $totalRevenue = DB::table('tickets')
            ->where('event_id', $eventId)
            ->where('status', '!=', 'cancelled')
            ->sum('price_paid');

        $uniqueParticipants = DB::table('tickets')
            ->where('event_id', $eventId)
            ->where('status', '!=', 'cancelled')
            ->distinct('user_id')
            ->count('user_id');

        $checkedInParticipants = DB::table('tickets')
            ->where('event_id', $eventId)
            ->where('status', 'used')
            ->distinct('user_id')
            ->count('user_id');

        $viewsCount = DB::table('event_views')
            ->where('event_id', $eventId)
            ->count();

        $favoritesCount = DB::table('event_favorites')
            ->where('event_id', $eventId)
            ->count();

        return [
            'total_tickets' => $totalTickets,
            'total_revenue' => $totalRevenue,
            'unique_participants' => $uniqueParticipants,
            'checked_in_participants' => $checkedInParticipants,
            'views_count' => $viewsCount,
            'favorites_count' => $favoritesCount,
            'conversion_rate' => $viewsCount > 0 ? round(($totalTickets / $viewsCount) * 100, 2) : 0
        ];
    }

    /**
     * Obtenir l'évolution des ventes d'un événement
     */
    private function getEventSalesEvolution($eventId)
    {
        $salesData = DB::table('tickets')
            ->where('event_id', $eventId)
            ->where('status', '!=', 'cancelled')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as tickets_sold')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return [
            'labels' => $salesData->pluck('date')->map(function ($date) {
                return Carbon::parse($date)->format('d/m');
            })->toArray(),
            'data' => $salesData->pluck('tickets_sold')->toArray()
        ];
    }

    /**
     * Obtenir les statistiques par type de billet
     */
    private function getTicketTypesStats($eventId)
    {
        return DB::table('ticket_types')
            ->leftJoin('tickets', 'ticket_types.id', '=', 'tickets.ticket_type_id')
            ->where('ticket_types.event_id', $eventId)
            ->select(
                'ticket_types.name',
                'ticket_types.price',
                'ticket_types.quantity_available',
                DB::raw('COUNT(tickets.id) as tickets_sold'),
                DB::raw('SUM(tickets.price_paid) as revenue')
            )
            ->where(function ($query) {
                $query->whereNull('tickets.status')
                      ->orWhere('tickets.status', '!=', 'cancelled');
            })
            ->groupBy('ticket_types.id', 'ticket_types.name', 'ticket_types.price', 'ticket_types.quantity_available')
            ->get();
    }

    /**
     * Exporter les statistiques en CSV
     */
    public function exportCsv(Request $request)
    {
        $organizerId = Auth::id();
        $type = $request->get('type', 'general');

        $filename = 'statistiques_' . $type . '_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($organizerId, $type) {
            $file = fopen('php://output', 'w');

            switch ($type) {
                case 'events':
                    $this->exportEventsData($file, $organizerId);
                    break;
                case 'sales':
                    $this->exportSalesData($file, $organizerId);
                    break;
                default:
                    $this->exportGeneralData($file, $organizerId);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportEventsData($file, $organizerId)
    {
        fputcsv($file, ['Événement', 'Date', 'Statut', 'Billets Vendus', 'Revenus']);

        $events = DB::table('events')
            ->where('organizer_id', $organizerId)
            ->leftJoin('tickets', 'events.id', '=', 'tickets.event_id')
            ->select(
                'events.title',
                'events.start_date',
                'events.status',
                DB::raw('COUNT(tickets.id) as tickets_sold'),
                DB::raw('SUM(tickets.price_paid) as revenue')
            )
            ->where(function ($query) {
                $query->whereNull('tickets.status')
                      ->orWhere('tickets.status', '!=', 'cancelled');
            })
            ->groupBy('events.id', 'events.title', 'events.start_date', 'events.status')
            ->get();

        foreach ($events as $event) {
            fputcsv($file, [
                $event->title,
                Carbon::parse($event->start_date)->format('d/m/Y H:i'),
                $event->status,
                $event->tickets_sold,
                number_format($event->revenue, 2)
            ]);
        }
    }

    private function exportSalesData($file, $organizerId)
    {
        fputcsv($file, ['Date', 'Billets Vendus', 'Revenus']);

        $salesData = $this->getSalesChartData($organizerId, 90);

        foreach ($salesData['labels'] as $index => $label) {
            fputcsv($file, [
                $label,
                $salesData['tickets'][$index],
                number_format($salesData['revenue'][$index], 2)
            ]);
        }
    }

    private function exportGeneralData($file, $organizerId)
    {
        $stats = $this->getGeneralStats($organizerId);

        fputcsv($file, ['Statistique', 'Valeur']);
        fputcsv($file, ['Événements totaux', $stats['total_events']]);
        fputcsv($file, ['Événements actifs', $stats['active_events']]);
        fputcsv($file, ['Billets vendus', $stats['total_tickets']]);
        fputcsv($file, ['Revenus totaux', number_format($stats['total_revenue'], 2)]);
        fputcsv($file, ['Participants uniques', $stats['total_participants']]);
    }
}
