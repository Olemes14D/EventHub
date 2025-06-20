<?php

namespace App\Http\Controllers;

use App\Models\TicketType;
use App\Models\Event;
use Illuminate\Http\Request;

class TicketTypeController extends Controller
{
    public function index(Request $request)
    {
        $eventId = $request->query('event');
        $event = Event::findOrFail($eventId);
        $ticketTypes = TicketType::where('event_id', $eventId)->get();

        return view('organizer.ticket-types.index', compact('event', 'ticketTypes'));
    }

    public function create(Request $request)
    {
        $eventId = $request->query('event');
        $event = Event::findOrFail($eventId);

        return view('organizer.ticket-types.create', compact('event'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'quantity_available' => 'required|integer|min:1',
            'sale_start_date' => 'nullable|date',
            'sale_end_date' => 'nullable|date|after_or_equal:sale_start_date',
            'min_quantity_per_order' => 'nullable|integer|min:1',
            'max_quantity_per_order' => 'nullable|integer|min:1',
            'access_type' => 'required|in:physical,virtual,both',
            'status' => 'required|in:active,inactive,sold_out',
        ]);

        TicketType::create([
            'event_id' => $validated['event_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
            'price' => $validated['price'],
            'currency' => $validated['currency'],
            'quantity_available' => $validated['quantity_available'],
            'quantity_sold' => 0,
            'sale_start_date' => $validated['sale_start_date'] ?? null,
            'sale_end_date' => $validated['sale_end_date'] ?? null,
            'min_quantity_per_order' => $validated['min_quantity_per_order'] ?? 1,
            'max_quantity_per_order' => $validated['max_quantity_per_order'] ?? $validated['quantity_available'],
            'access_type' => $validated['access_type'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('organizer.ticket-types.index', ['event' => $validated['event_id']])
            ->with('success', 'Type de billet créé avec succès.');
    }

    public function edit($id)
    {
        $ticketType = TicketType::findOrFail($id);
        return view('organizer.ticket-types.edit', compact('ticketType'));
    }

    public function update(Request $request, $id)
    {
        $ticketType = TicketType::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|max:10',
            'quantity_available' => 'required|integer|min:1',
            'sale_start_date' => 'nullable|date',
            'sale_end_date' => 'nullable|date|after_or_equal:sale_start_date',
            'min_quantity_per_order' => 'nullable|integer|min:1',
            'max_quantity_per_order' => 'nullable|integer|min:1',
            'access_type' => 'required|in:physical,virtual,both',
            'status' => 'required|in:active,inactive,sold_out',
        ]);

        $ticketType->update($validated);

        return redirect()->route('organizer.ticket-types.index', ['event' => $ticketType->event_id])
            ->with('success', 'Type de billet mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $ticketType = TicketType::findOrFail($id);
        $eventId = $ticketType->event_id;
        $ticketType->delete();

        return redirect()->route('organizer.ticket-types.index', ['event' => $eventId])
            ->with('success', 'Type de billet supprimé avec succès.');
    }
}
