<?php

use App\Http\Controllers\LandingController;

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/queue', [LandingController::class, 'queue'])->name('queue');
