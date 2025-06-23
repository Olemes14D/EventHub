<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ParticipantController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:participant']);
    }

    /**
     * Dashboard du participant
     */

    public function index(Event $event)
    {
        // Récupérer les participants liés à l'événement
        $participants = $event->participants; // Assure-toi que la relation 'participants' existe dans ton modèle Event

        return view('organizer.participants.index', compact('event', 'participants'));
    }
    public function dashboard()
    {
        $participant = Auth::user();

        // Statistiques du participant
        $totalTickets = Ticket::where('user_id', $participant->id)
            ->where('status', '!=', 'cancelled')
            ->count();

        $upcomingEvents = Ticket::where('user_id', $participant->id)
            ->where('status', '!=', 'cancelled')
            ->with(['event', 'ticketType'])
            ->whereHas('event', function($query) {
                $query->where('start_date', '>', now());
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $totalSpent = Order::where('user_id', $participant->id)
            ->where('status', 'completed')
            ->sum('total_amount');

        // Événements à venir
        $upcomingEventsCount = Ticket::where('user_id', $participant->id)
            ->where('status', '!=', 'cancelled')
            ->whereHas('event', function($query) {
                $query->where('start_date', '>', now());
            })
            ->count();

        $upcomingTickets = Ticket::where('user_id', $participant->id)
            ->where('status', '!=', 'cancelled')
            ->with(['event', 'ticketType'])
            ->whereHas('event', function($query) {
                $query->where('start_date', '>', now());
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Historique des événements
        $pastTickets = Ticket::where('user_id', $participant->id)
            ->where('status', '!=', 'cancelled')
            ->with(['event', 'ticketType'])
            ->whereHas('event', function($query) {
                $query->where('end_date', '<', now());
            })
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        $favoriteEvents = Event::whereHas('favorites', function ($query) use ($participant) {
        $query->where('user_id', $participant->id);
            })->get();

        $loyaltyPoints = \App\Models\LoyaltyPoint::where('user_id', $participant->id)->sum('points');

        $user = auth()->user();
        $recentActivity = DB::table('activities')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        $loyaltyHistory = \App\Models\LoyaltyPoint::where('user_id', $participant->id)
                    ->orderBy('created_at', 'desc')
                    ->limit(10)
                    ->get();
        return view('participants.dashboard', compact(
            'totalTickets',
            'upcomingEvents',
            'totalSpent',
            'upcomingTickets',
            'pastTickets',
            'favoriteEvents',
            'loyaltyPoints',
            'upcomingTickets',
            'recentActivity',
            'loyaltyHistory'
        ));
    }

    /**
     * Mes billets
     */
    public function myTickets()
    {
        $tickets = Ticket::where('user_id', Auth::id())
            ->with(['event', 'ticketType'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('participants.tickets', compact('tickets'));
    }

    /**
     * Mes commandes
     */
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['event'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('participants.orders', compact('orders'));
    }

    /**
     * Événements disponibles
     */
    public function events()
    {
        $events = Event::where('status', 'published')
            ->where('visibility', 'public')
            ->where('start_date', '>', now())
            ->with(['category', 'ticketTypes'])
            ->orderBy('start_date', 'asc')
            ->paginate(12);

        return view('home.index', compact('events'));
    }
}
