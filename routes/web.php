<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PlatformController;


Route::get('/', [GameController::class, 'index'])->name('home');

Route::get('/game/{id}', [GameController::class, 'show'])
    ->whereNumber('id')
    ->name('games.show');

Route::view('/wishlist', 'wishlist')->name('wishlist');

Route::view('/login', 'login')->name('login');

Route::resource('games', GameController::class)->except(['index', 'show']);

Route::resource('categories', CategoryController::class)->except(['show']);
Route::resource('platforms', PlatformController::class)->except(['show']);

