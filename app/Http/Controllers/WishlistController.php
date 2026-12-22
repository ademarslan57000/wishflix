<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $games = $request->user()
            ->wishlist()
            ->with(['category', 'platforms'])
            ->get();

        return view('wishlist', compact('games'));
    }

    public function store(Request $request, Game $game): RedirectResponse
    {
        $request->user()->wishlist()->syncWithoutDetaching([$game->id]);

        return back()->with('success', 'Jeu ajouté à votre wishlist !');
    }

    public function destroy(Request $request, Game $game): RedirectResponse
    {
        $request->user()->wishlist()->detach($game->id);

        return back()->with('success', 'Jeu retiré de votre wishlist.');
    }
}
