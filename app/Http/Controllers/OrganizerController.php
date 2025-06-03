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

class OrganizerController extends Controller
{
    public function __construct()
    {
        // $this->middleware(['auth', 'role:organizer']);
    }

    /**
     * Dashboard de l'organisateur
     */
    public function dashboard()
    {
       $organizer = Auth::user();

    // Statistiques de l'organisateur
    $totalEvents = Event::where('organizer_id', $organizer->id)->count();
    $publishedEvents = Event::where('organizer_id', $organizer->id)->where('status', 'published')->count();
    $upcomingEvents = Event::where('organizer_id', $organizer->id)->upcoming()->count();

    // Revenus totaux
    $totalRevenue = Order::whereHas('event', function($query) use ($organizer) {
        $query->where('organizer_id', $organizer->id);
    })->where('status', 'completed')->sum('total_amount');

    // Billets vendus
    $totalTicketsSold = Ticket::whereHas('event', function($query) use ($organizer) {
        $query->where('organizer_id', $organizer->id);
    })->where('status', '!=', 'cancelled')->count();

    // Alias pour la compatibilité avec le template
    $ticketsSold = $totalTicketsSold;

    // Billets restants (capacité totale - billets vendus)
    $totalCapacity = Event::where('organizer_id', $organizer->id)
        ->where('status', 'published')
        ->sum('max_capacity');
    $ticketsRemaining = $totalCapacity - $totalTicketsSold;

    // Taux de conversion (billets vendus / capacité totale)
    $conversionRate = $totalCapacity > 0 ? round(($totalTicketsSold / $totalCapacity) * 100, 2) : 0;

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

    // Récupérer l'événement actuel (le plus récent ou celui sélectionné)
    $event = Event::where('organizer_id', $organizer->id)
        ->where('status', 'published')
        ->upcoming()
        ->first();

    // AJOUTEZ CECI : Récupérer les catégories pour le menu déroulant
    $categories = Category::all();

    return view('organizer.dashboard', compact(
        'totalEvents',
        'publishedEvents',
        'upcomingEvents',
        'totalRevenue',
        'totalTicketsSold',
        'ticketsSold',
        'ticketsRemaining',
        'conversionRate',
        'ticketTypes',
        'recentOrders', // AJOUTEZ recentOrders
        'recentEvents',
        'event',
        'categories'
    ));

    }

    /**
     * Liste des événements de l'organisateur
     */
    public function events()
    {
        $events = Event::where('organizer_id', Auth::id())
            ->with(['category', 'ticketTypes'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('organizer.events.index', compact('events'));
    }

    /**
     * Formulaire de création d'événement
     */
    public function createEvent()
    {
        $categories = Category::all();
        return view('organizer.events.create', compact('categories'));
    }

    /**
     * Enregistrer un nouvel événement
     */
    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'short_description' => 'required|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'venue_type' => 'required|in:physical,virtual,hybrid',
            'venue_name' => 'required_if:venue_type,physical,hybrid|string|max:255',
            'venue_address' => 'required_if:venue_type,physical,hybrid|string',
            'venue_city' => 'required_if:venue_type,physical,hybrid|string|max:255',
            'venue_country' => 'required_if:venue_type,physical,hybrid|string|max:255',
            'max_capacity' => 'nullable|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'visibility' => 'required|in:public,private,unlisted',
        ]);

        $validated['organizer_id'] = Auth::id();
        $validated['status'] = 'draft';

        // Gestion de l'image de couverture
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('events', 'public');
        }

        $event = Event::create($validated);

        return redirect()->route('organizer.events.edit', $event)
            ->with('success', 'Événement créé avec succès! Vous pouvez maintenant configurer les billets.');
    }

    /**
     * Formulaire d'édition d'événement
     */
    public function editEvent(Event $event)
    {
        // Vérifier que l'utilisateur est le propriétaire de l'événement
        if ($event->organizer_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cet événement.');
        }

        $categories = Category::all();
        $ticketTypes = $event->ticketTypes;

        return view('organizer.events.edit', compact('event', 'categories', 'ticketTypes'));
    }

    /**
     * Mettre à jour un événement
     */
    public function updateEvent(Request $request, Event $event)
    {
        // Vérifier que l'utilisateur est le propriétaire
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

        // Gestion de l'image de couverture
        if ($request->hasFile('cover_image')) {
            // Supprimer l'ancienne image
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

        // Vérifier s'il y a des billets vendus
        $ticketsSold = $event->tickets()->where('status', '!=', 'cancelled')->count();
        if ($ticketsSold > 0) {
            return redirect()->back()->with('error', 'Impossible de supprimer un événement avec des billets vendus.');
        }

        // Supprimer l'image de couverture
        if ($event->cover_image && Storage::disk('public')->exists($event->cover_image)) {
            Storage::disk('public')->delete($event->cover_image);
        }

        $event->delete();

        return redirect()->route('organizer.events.index')->with('success', 'Événement supprimé avec succès!');
    }

    /**
     * Afficher les participants d'un événement
     */
    public function participants(Event $event)
    {
        if ($event->organizer_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à voir les participants de cet événement.');
        }

        $participants = $event->tickets()
            ->with(['user', 'ticketType'])
            ->where('status', '!=', 'cancelled')
            ->paginate(20);

        return view('organizer.events.participants', compact('event', 'participants'));
    }

    /**
     * Afficher les statistiques
     */
    public function statistics()
    {
        $organizer = Auth::user();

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

        return view('organizer.statistics', compact('monthlyRevenue', 'topEvents'));
    }

    /**
     * Gestion des types de billets
     */
    public function manageTickets(Event $event)
    {
        if ($event->organizer_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à gérer les billets de cet événement.');
        }

        $ticketTypes = $event->ticketTypes;
        return view('organizer.events.tickets', compact('event', 'ticketTypes'));
    }
}
