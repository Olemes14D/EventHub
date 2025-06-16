<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event; // Assurez-vous que votre modèle Event existe
use App\Models\Ticket; // Assurez-vous que votre modèle Ticket existe
use App\Models\User; // Assurez-vous que votre modèle User existe
use Carbon\Carbon; // Pour la manipulation des dates

class StatisticsController extends Controller
{
    /**
     * Affiche le tableau de bord avec les statistiques principales.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Récupérer l'utilisateur organisateur actuellement authentifié
        // Assurez-vous que l'authentification est gérée par le middleware 'auth' et que l'utilisateur a un ID.
        $organizerId = auth()->id();

        // Statistiques principales pour les cartes
        // Nombre d'événements actifs (ex: statut 'published' et date de fin future)
        $activeEventsCount = Event::where('organizer_id', $organizerId)
                                  ->where('status', 'published')
                                  ->where('end_date', '>=', Carbon::now())
                                  ->count();

        // Nombre total de billets vendus par l'organisateur
        $ticketsSold = Ticket::whereHas('event', function ($query) use ($organizerId) {
                                $query->where('organizer_id', $organizerId);
                            })->count();

        // Revenus totaux (somme des prix des billets vendus)
        // Ceci suppose que votre modèle Ticket a une relation avec le prix du billet ou stocke le prix
        $totalRevenue = Ticket::whereHas('event', function ($query) use ($organizerId) {
                                $query->where('organizer_id', $organizerId);
                            })->sum('price'); // Assurez-vous que 'price' est le champ correct sur votre table tickets

        // Nombre total de participants uniques (basé sur les user_id des billets vendus)
        $totalParticipants = Ticket::whereHas('event', function ($query) use ($organizerId) {
                                $query->where('organizer_id', $organizerId);
                            })->distinct('user_id')->count('user_id');

        // Événements récents (pour le tableau)
        $recentEvents = Event::where('organizer_id', $organizerId)
                              ->orderBy('created_at', 'desc')
                              ->take(5) // Limiter à 5 événements récents
                              ->with('category', 'tickets') // Charger la catégorie et les tickets pour afficher les détails
                              ->get();

        // Données pour le graphique des ventes (les 30 derniers jours)
        $salesChartData = $this->getSalesChartData($organizerId);

        // Activité récente (exemple, vous devrez peut-être adapter cela à votre modèle de log d'activité/notifications)
        // Pour cet exemple, nous allons simuler quelques activités.
        // En production, vous auriez une table 'activities' ou 'notifications'
        $recentActivities = [
            (object)['message' => 'Nouveau billet vendu pour "Conférence Tech 2025"', 'created_at' => Carbon::now()->subMinutes(15), 'icon_class' => 'fas fa-ticket-alt', 'icon_bg_color' => '#d4edda', 'icon_color' => '#155724'],
            (object)['message' => 'Événement "Workshop IA" mis à jour', 'created_at' => Carbon::now()->subHours(2), 'icon_class' => 'fas fa-edit', 'icon_bg_color' => '#cce5ff', 'icon_color' => '#004085'],
            (object)['message' => 'Nouvel organisateur rejoint l\'équipe', 'created_at' => Carbon::now()->subDay(1), 'icon_class' => 'fas fa-user-plus', 'icon_bg_color' => '#ffeeba', 'icon_color' => '#856404'],
        ];

        // Notifications (exemple, simulez quelques notifications)
        $notifications = [
            (object)['title' => 'Rappel : Événement "Festival Musique" commence demain !', 'message' => 'Assurez-vous que tout est prêt.', 'type_color' => '#d1ecf1'],
            (object)['title' => 'Paiement en attente', 'message' => 'Un paiement pour 5 billets est en attente de confirmation.', 'type_color' => '#f8d7da'],
        ];


        return view('organizer.dashboard', compact(
            'activeEventsCount',
            'ticketsSold',
            'totalRevenue',
            'totalParticipants',
            'recentEvents',
            'salesChartData',
            'recentActivities',
            'notifications'
        ));
    }

    /**
     * Prépare les données des ventes de billets pour le graphique Chart.js.
     *
     * @param int $organizerId L'ID de l'organisateur
     * @return array
     */
    public function getSalesChartData(int $organizerId): array
    {
        $days = 30; // Nombre de jours pour le graphique
        $endDate = Carbon::now();
        $startDate = Carbon::now()->subDays($days);

        $sales = Ticket::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereHas('event', function ($query) use ($organizerId) {
                $query->where('organizer_id', $organizerId);
            })
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $labels = [];
        $data = [];
        $currentDate = $startDate->copy();

        while ($currentDate->lte($endDate)) {
            $dateString = $currentDate->toDateString();
            $labels[] = $currentDate->format('d M'); // Format plus lisible pour l'axe X
            $ticketCount = $sales->where('date', $dateString)->first();
            $data[] = $ticketCount ? $ticketCount->count : 0;
            $currentDate->addDay();
        }

        return [
            'labels' => $labels,
            'data' => $data,
        ];
    }
}
