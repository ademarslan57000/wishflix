<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    private array $games = [
        1 => [
            'title' => 'Elden Ring',
            'synopsis' => 'Un RPG d\'action dans un monde ouvert impitoyable.',
            'release_year' => 2022,
            'rating' => 9.5,
            'category' => 'RPG',
            'platforms' => ['PC', 'PS5', 'Xbox'],
            'cover_url' => 'https://via.assets.so/game.png?id=1&q=95&w=300&h=450&fit=cover',
        ],
        2 => [
            'title' => 'Hollow Knight',
            'synopsis' => 'Explorez un royaume souterrain peuplé d\'insectes et de héros.',
            'release_year' => 2017,
            'rating' => 9.2,
            'category' => 'Metroidvania',
            'platforms' => ['PC', 'Switch', 'PS4'],
            'cover_url' => 'https://via.assets.so/game.png?id=2&q=95&w=300&h=450&fit=cover',
        ],
        3 => [
            'title' => 'Cyberpunk 2077',
            'synopsis' => 'Plongez dans Night City, une mégalopole obsédée par le pouvoir.',
            'release_year' => 2020,
            'rating' => 8.6,
            'category' => 'Action-RPG',
            'platforms' => ['PC', 'PS5', 'Xbox'],
            'cover_url' => 'https://via.assets.so/game.png?id=3&q=95&w=300&h=450&fit=cover',
        ],
        4 => [
            'title' => 'Hades',
            'synopsis' => 'Défiez le dieu des morts pour vous échapper des Enfers.',
            'release_year' => 2020,
            'rating' => 9.4,
            'category' => 'Roguelike',
            'platforms' => ['PC', 'Switch', 'PS5'],
            'cover_url' => 'https://via.assets.so/game.png?id=4&q=95&w=300&h=450&fit=cover',
        ],
    ];

    public function index()
    {
        return view('home', ['games' => $this->games]);
    }

   public function show(int $id)
{
    abort_unless(isset($this->games[$id]), 404);

    return view('game-detail', [
        'game' => $this->games[$id],
        'id' => $id,
    ]);
}

}
