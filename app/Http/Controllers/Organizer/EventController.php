<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use App\Models\TicketType;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with(['category', 'ticketTypes', 'tickets'])
            ->where('organizer_id', Auth::id());

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $events = $query->orderBy('created_at', 'desc')->paginate(10);
        $categories = Category::all();

        return view('organizer.events.index', compact('events', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('organizer.events.create', compact('categories'));
    }

    public function store(StoreEventRequest $request)
    {
        $eventData = $request->validated();
        $eventData['organizer_id'] = Auth::id();

        // Upload de l'image de couverture
        if ($request->hasFile('cover_image')) {
            $eventData['cover_image'] = $request->file('cover_image')->store('events/covers', 'public');
        }

        // Gestion de la galerie
        if ($request->hasFile('gallery')) {
            $galleryImages = [];
            foreach ($request->file('gallery') as $image) {
                $galleryImages[] = $image->store('events/gallery', 'public');
            }
            $eventData['gallery'] = json_encode($galleryImages);
        }

        // Gestion des tags
        if ($request->filled('tags')) {
            $eventData['tags'] = json_encode(explode(',', $request->tags));
        }

        $event = Event::create($eventData);

        // Création des types de billets
        if ($request->filled('ticket_types')) {
            foreach ($request->ticket_types as $ticketType) {
                $event->ticketTypes()->create([
                    'name' => $ticketType['name'],
                    'description' => $ticketType['description'] ?? null,
                    'price' => $ticketType['price'],
                    'currency' => $ticketType['currency'] ?? 'EUR',
                    'quantity_available' => $ticketType['quantity_available'],
                    'sale_start_date' => $ticketType['sale_start_date'] ?? now(),
                    'sale_end_date' => $ticketType['sale_end_date'] ?? $event->start_date,
                    'max_quantity_per_order' => $ticketType['max_quantity_per_order'] ?? 10,
                    'access_type' => $ticketType['access_type'] ?? 'both',
                    'status' => 'active'
                ]);
            }
        }

        return redirect()->route('organizer.events.index')
            ->with('success', 'Événement créé avec succès!');
    }

    public function show(Event $event)
    {
        $this->authorize('view', $event);

        $event->load(['category', 'ticketTypes', 'tickets.user', 'eventTeam.user']);

        // Statistiques de l'événement
        $stats = [
            'total_tickets_sold' => $event->tickets()->where('status', 'valid')->count(),
            'total_revenue' => $event->orders()->where('status', 'completed')->sum('total_amount'),
            'total_views' => $event->eventViews()->count(),
            'unique_visitors' => $event->eventViews()->distinct('ip_address')->count(),
            'conversion_rate' => $event->eventViews()->count() > 0
                ? round(($event->tickets()->count() / $event->eventViews()->count()) * 100, 2)
                : 0
        ];

        return view('organizer.events.show', compact('event', 'stats'));
    }

    public function edit(Event $event)
    {
        $this->authorize('update', $event);

        $categories = Category::all();
        $event->load('ticketTypes');

        return view('organizer.events.edit', compact('event', 'categories'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $this->authorize('update', $event);

        $eventData = $request->validated();

        // Upload de l'image de couverture
        if ($request->hasFile('cover_image')) {
            if ($event->cover_image) {
                Storage::disk('public')->delete($event->cover_image);
            }
            $eventData['cover_image'] = $request->file('cover_image')->store('events/covers', 'public');
        }

        // Gestion de la galerie
        if ($request->hasFile('gallery')) {
            if ($event->gallery) {
                $oldGallery = json_decode($event->gallery, true);
                foreach ($oldGallery as $image) {
                    Storage::disk('public')->delete($image);
                }
            }

            $galleryImages = [];
            foreach ($request->file('gallery') as $image) {
                $galleryImages[] = $image->store('events/gallery', 'public');
            }
            $eventData['gallery'] = json_encode($galleryImages);
        }

        // Gestion des tags
        if ($request->filled('tags')) {
            $eventData['tags'] = json_encode(explode(',', $request->tags));
        }

        $event->update($eventData);

        return redirect()->route('organizer.events.show', $event)
            ->with('success', 'Événement mis à jour avec succès!');
    }

    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        // Vérifier s'il y a des billets vendus
        if ($event->tickets()->where('status', 'valid')->exists()) {
            return redirect()->back()
                ->with('error', 'Impossible de supprimer un événement avec des billets vendus.');
        }

        // Supprimer les images
        if ($event->cover_image) {
            Storage::disk('public')->delete($event->cover_image);
        }

        if ($event->gallery) {
            $gallery = json_decode($event->gallery, true);
            foreach ($gallery as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $event->delete();

        return redirect()->route('organizer.events.index')
            ->with('success', 'Événement supprimé avec succès!');
    }

    public function duplicate(Event $event)
    {
        $this->authorize('view', $event);

        $newEvent = $event->replicate();
        $newEvent->title = $event->title . ' (Copie)';
        $newEvent->status = 'draft';
        $newEvent->start_date = null;
        $newEvent->end_date = null;
        $newEvent->created_at = now();
        $newEvent->updated_at = now();
        $newEvent->save();

        // Dupliquer les types de billets
        foreach ($event->ticketTypes as $ticketType) {
            $newTicketType = $ticketType->replicate();
            $newTicketType->event_id = $newEvent->id;
            $newTicketType->quantity_sold = 0;
            $newTicketType->save();
        }

        return redirect()->route('organizer.events.edit', $newEvent)
            ->with('success', 'Événement dupliqué avec succès!');
    }
}
