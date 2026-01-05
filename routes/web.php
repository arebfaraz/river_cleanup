<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GarbageLevelController;

Route::get('/', function () {
    return redirect('/river-garbage');
});



Route::get('/river-garbage', [GarbageLevelController::class, 'index']);
Route::post('/river-garbage', [GarbageLevelController::class, 'showView']);
Route::get('/nearest-river', [GarbageLevelController::class, 'nearestRiver']);
Route::get('/stations', [GarbageLevelController::class, 'getStations']);
Route::get('/garbage-index', [GarbageLevelController::class, 'getGarbageIndex']);
