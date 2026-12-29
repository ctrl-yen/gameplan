<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();

        return view('events.index', ['events' => $events]);
    }

    public function create()
    {
        $categories = Category::all();

        return view('events.create', ['categories' => $categories]);
    }
}
