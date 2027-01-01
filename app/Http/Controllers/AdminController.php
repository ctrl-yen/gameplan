<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class AdminController extends Controller
{
    public function index()
    {
        $events = Event::all();

        return view('admin.events', ['events' => $events]);
    }

    //
    public function toggle(Event $event)
    {
        $event->is_active = ! $event->is_active;
        $event->save();

        return redirect('/admin/events');
    }
}
