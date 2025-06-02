<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        
        $query = Event::with(['category', 'organizer', 'ticketTypes'])
            ->published()
            ->public()
            ->upcoming();

        // Filtres
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%')
                  ->orWhere('venue_name', 'like', '%' . $request->search . '%')
                  ->orWhere('venue_city', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('venue_city')) {
            $query->where('venue_city', $request->venue_city);
        }

        if ($request->filled('venue_type')) {
            $query->where('venue_type', $request->venue_type);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }

        if ($request->filled('price_range')) {
            $this->applyPriceFilter($query, $request->price_range);
        }

        if ($request->boolean('available_only')) {
            $query->whereHas('ticketTypes', function ($q) {
                $q->where('quantity_available', '>', 'quantity_sold')
                  ->where('status', 'active');
            });
        }

        // Tri
        $this->applySorting($query, $request->get('sort', 'start_date_asc'));

        // Événements en vedette en premier
        $query->orderBy('featured', 'desc');

        $events = $query->paginate(12);

        // Pour AJAX
        if ($request->wantsJson()) {
            return response()->json([
                'events' => $events->items(),
                'total' => $events->total(),
                'current_page' => $events->currentPage(),
                'last_page' => $events->lastPage()
            ]);
        }

        $categories = Category::all();
        $cities = Event::distinct()->pluck('venue_city')->filter();

        return view('events.index', compact('events', 'categories', 'cities'));
    }

    public function show(Event $event)
    {
        $event->load(['category', 'organizer', 'ticketTypes']);

        return view('events.show', compact('event'));
    }

    public function filter(Request $request)
    {
        // Même logique que index() mais pour AJAX
        return $this->index($request);
    }

    private function applyPriceFilter($query, $priceRange)
    {
        switch ($priceRange) {
            case 'free':
                $query->whereHas('ticketTypes', function ($q) {
                    $q->where('price', 0);
                });
                break;
            case '0-50':
                $query->whereHas('ticketTypes', function ($q) {
                    $q->whereBetween('price', [0, 50]);
                });
                break;
            case '50-100':
                $query->whereHas('ticketTypes', function ($q) {
                    $q->whereBetween('price', [50, 100]);
                });
                break;
            case '100+':
                $query->whereHas('ticketTypes', function ($q) {
                    $q->where('price', '>', 100);
                });
                break;
        }
    }

    private function applySorting($query, $sort)
    {
        switch ($sort) {
            case 'start_date_asc':
                $query->orderBy('start_date', 'asc');
                break;
            case 'start_date_desc':
                $query->orderBy('start_date', 'desc');
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            case 'created_at_desc':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('start_date', 'asc');
        }
    }
}
