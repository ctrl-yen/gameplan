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

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'city' => 'required|max:255',
            'starts_at' => 'required|date|after:now',
            'category_id' => 'required|exists:categories,id',
        ]);

        $event = new Event();
        $event->user_id = $request->user()->id;
        $event->title = $data['title'];
        $event->description = $data['description'];
        $event->city = $data['city'];
        $event->starts_at = $data['starts_at'];
        $event->category_id = $data['category_id'];

        $event->save();

        return redirect('/events');
    }

    public function destroy(Request $request, Event $event)
    {
        if ($event->user_id !== $request->user()->id) {
            abort(403);
        }

        $event->delete();

        return redirect('/events');
    }
}
