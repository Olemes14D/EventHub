<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventFavorite;
use Illuminate\Http\Request;

class EventFavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id'
        ]);

        $favorite = EventFavorite::firstOrCreate([
            'user_id' => auth()->id(),
            'event_id' => $request->event_id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Événement ajouté aux favoris',
            'favorited' => true
        ]);
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id'
        ]);

        EventFavorite::where([
            'user_id' => auth()->id(),
            'event_id' => $request->event_id
        ])->delete();

        return response()->json([
            'success' => true,
            'message' => 'Événement retiré des favoris',
            'favorited' => false
        ]);
    }
}
