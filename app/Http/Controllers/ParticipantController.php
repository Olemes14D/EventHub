<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParticipantController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:participant']);
    }

    /**
     * Dashboard du participant
     */
    public function dashboard()
    {
        $participant = Auth::user();

        // Statistiques du participant
        $totalTickets = Ticket::where('user_id', $participant->id)
            ->where('status', '!=', 'cancelled')
            ->count();

        $upcomingEvents = Ticket::where('user_id', $participant->id)
            ->where('status', '!=', 'cancelled')
            ->whereHas('event', function($query) {
                $query->where('start_date', '>', now());
            })
            ->count();

        $totalSpent = Order::where('user_id', $participant->id)
            ->where('status', 'completed')
            ->sum('total_amount');

        // Événements à venir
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

        return view('participants.dashboard', compact(
            'totalTickets',
            'upcomingEvents',
            'totalSpent',
            'upcomingTickets',
            'pastTickets',
            'favoriteEvents',
            'loyaltyPoints'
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

        return view('participants.events', compact('events'));
    }
}
