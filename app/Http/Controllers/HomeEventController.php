<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeEventController extends Controller
{
    public function index()
    {
        return view('events.index'); // Crée aussi cette vue dans resources/views/events/index.blade.php
    }
}
