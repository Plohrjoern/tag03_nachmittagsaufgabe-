<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

use Illuminate\Support\Facades\Http;

Route::get('/', [PageController::class, 'index']);

Route::get('/ortfluss', [PageController::class, 'ortfluss']);

Route::get('/impressum', [PageController::class, 'impressum']);

Route::get('/links', [PageController::class, 'links']);

Route::get('/namen', [PageController::class, 'namen']);



Route::get('/fahrplan', function () {
    $response = Http::get('https://dbf.finalrewind.org/Hannover-Nordstadt.json?version=3');

    $daten = $response->json();

    // dd($response->status(), $daten);

    $abfahrten = array_slice($daten['departures'] ?? [], 0, 5);

    return view('fahrplan', ['abfahrten' => $abfahrten]);
});


