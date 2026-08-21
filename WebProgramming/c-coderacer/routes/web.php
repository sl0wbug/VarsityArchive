<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RaceController;

Route::get('/', [RaceController::class, 'index'])->name('race.index');
Route::get('/race/{program}', [RaceController::class, 'show'])->name('race.show');