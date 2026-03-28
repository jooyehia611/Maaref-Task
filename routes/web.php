<?php

use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PlaylistController;
use Illuminate\Support\Facades\Route;

Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/', [PlaylistController::class, 'index'])->name('playlists.index');
Route::post('/fetch', [PlaylistController::class, 'fetch'])
    ->middleware('throttle:8,1')
    ->name('playlists.fetch');
