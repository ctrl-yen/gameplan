<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $city = 'Delft';

        return view('events.index', ['city' => $city]);
    }
}
