<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Database\Eloquent\Factories\Factory;

class GameFactory extends Factory
{
    protected $model = Game::class;

    public function definition(): array
    {
        return [
            'title' => fake()->unique()->words(rand(2, 4), true),
            'synopsis' => fake()->paragraph(2),
            'release_year' => fake()->numberBetween(2010, 2026),
            'rating' => fake()->randomFloat(1, 2.5, 5.0),
            'playtime_hours' => fake()->numberBetween(8, 150),
            'cover_url' => 'https://picsum.photos/seed/' . fake()->unique()->slug(2) . '/300/450',
            'featured' => false,
            'status' => fake()->randomElement(['released', 'upcoming']),
            'category_id' => Category::factory(),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'featured' => true,
        ]);
    }
}
