<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Category;

class EventController extends Controller
{
    //laat alle events uit de database zien op de page
    public function index(Request $request)
    {
        $query = Event::where('is_active', true);

        if ($request->filled('search')) {
           $search = $request->search;

           $query->where(function ($q) use ($search) {
               $q->where('title', 'like', '%' . $search . '%')
                   ->orWhere('description', 'like', '%' . $search . '%');
           });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $events = $query->get();
        $categories = Category::all();
        $cities = Event::where('is_active', true)->distinct()->orderBy('city')->pluck('city');

        return view('events.index', ['events' => $events, 'categories' => $categories, 'cities' => $cities]);
    }

    //maakt een event aan
    public function create(Request $request)
    {
        $joined = $request->user()->joinedEvents()->count();

        if ($joined < 3) {
            return redirect('/events')->with('error', 'Meld je eerst aan voor 3 events. Je hebt er nu ' . $joined . '.');
        }

        $categories = Category::all();

        return view('events.create', ['categories' => $categories]);
    }

    //slaat een ingevoerde event op in de database
    public function store(Request $request)
    {
        $joined = $request->user()->joinedEvents()->count();

        if ($joined < 3) {
            return redirect('/events')->with('error', 'Meld je eerst aan voor 3 events. Je hebt er nu ' . $joined . '.');
        }

        //valideren of alles goed is ingevuld
        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'city' => 'required|max:255',
            'starts_at' => 'required|date|after:now',
            'category_id' => 'required|exists:categories,id',
        ]);

        //opslaan, dit is de query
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

    //verwijdert een event
    public function destroy(Request $request, Event $event)
    {
        //als de user id dat de event heeft aangemaakt niet juist is wordt hij teruggestuurd
        if ($event->user_id !== $request->user()->id) {
            abort(403);
        }

        $event->delete();

        return redirect('/events');
    }

    //updaten event
    public function edit(Request $request, Event $event)
    {
        if ($event->user_id !== $request->user()->id) {
            abort(403);
        }

        $categories = Category::all();

        return view('events.edit', ['event' => $event, 'categories' => $categories]);
    }

    public function update(Request $request, Event $event)
    {
        //check of het de juiste user is (authorizing)
        if ($event->user_id !== $request->user()->id) {
            abort(403);
        }

        //valideren of alles goed is ingevuld
        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
            'city' => 'required|max:255',
            'starts_at' => 'required|date|after:now',
            'category_id' => 'required|exists:categories,id',
        ]);

        //veranderingen opslaan, dit is de query
        $event->title = $data['title'];
        $event->description = $data['description'];
        $event->city = $data['city'];
        $event->starts_at = $data['starts_at'];
        $event->category_id = $data['category_id'];

        $event->save();

        return redirect('/events');
    }

    //voor het joinen in een event
    public function join(Request $request, Event $event)
    {
        $event->users()->syncWithoutDetaching([$request->user()->id]);

        return redirect('/events');
    }

    //voor het afmelden voor een event
    public function  leave(Request $request, Event $event)
    {
        $event->users()->detach($request->user()->id);
        return redirect('/events');
    }
}
