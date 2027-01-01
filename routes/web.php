<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

//de route naar de homepage
Route::get('/hallo', function (){
    return 'Welkome bij Gameplan!';
});

//route naar contact
Route::get('/contact', function (){
    return 'Dit is contact';
});

//route naar de pagina voor events
Route::get('/events', [EventController::class, 'index']);

//route naar de pagina om een event aan te maken
Route::get('/events/create', [EventController::class, 'create'])->middleware('auth');

//route dat instructies geeft voor het opslaan van een event
Route::post('/events', [EventController::class, 'store'])->middleware('auth');

//route dat instructies geeft voor het verwijderen van een event
Route::delete('/events/{event}', [EventController::class, 'destroy'])->middleware('auth');

//route naar de pagina om een event te editten
Route::get('/events/{event}/edit', [EventController::class, 'edit'])->middleware('auth');

//route dat instructies geeft om een event up te daten
Route::put('/events/{event}', [EventController::class, 'update'])->middleware('auth');

Route::post('/events/{event}/join', [EventController::class, 'join'])->middleware('auth');

Route::delete('/events/{event}/join', [EventController::class, 'leave'])->middleware('auth');

//2 checks of de gebruiker ingelogd is en een admin is
Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/admin/events', [AdminController::class, 'index']);
    Route::post('/admin/events/{event}/toggle', [AdminController::class, 'toggle']);
});
