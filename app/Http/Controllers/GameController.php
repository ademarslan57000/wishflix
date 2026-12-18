<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'games' => Game::all(),
        ]);
    }

    public function show(int $id): View
    {
        $game = Game::findOrFail($id);

        return view('game-detail', [
            'game' => $game,
            'id' => $game->id,
        ]);
    }
}
