<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        $platforms = Platform::all();

        $featuredGame = Game::factory()
            ->featured()
            ->recycle($categories)
            ->create();
        $featuredGame->platforms()->attach(
            $platforms->random(rand(1, 3))->pluck('id')
        );

        $games = Game::factory(19)
            ->recycle($categories)
            ->create();

        foreach ($games as $game) {
            $game->platforms()->attach(
                $platforms->random(rand(1, 3))->pluck('id')
            );
        }
    }
}
