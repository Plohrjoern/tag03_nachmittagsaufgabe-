<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'index']);

Route::get('/ortfluss', [PageController::class, 'ortfluss']);

Route::get('/impressum', [PageController::class, 'impressum']);

Route::get('/links', [PageController::class, 'links']);

Route::get('/namen', [PageController::class, 'namen']);
