<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGameRequest;
use App\Http\Requests\UpdateGameRequest;
use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(Request $request): View
    {
        $games = Game::query()
            ->with(['category', 'platforms'])
            ->when($request->query('category'), fn ($query, $id) =>
                $query->where('category_id', $id))
            ->when($request->query('search'), fn ($query, $search) =>
                $query->where('title', 'like', "%{$search}%"))
            ->paginate(9)
            ->withQueryString();

        $featured = Game::with(['category', 'platforms'])
            ->where('featured', true)
            ->first();

        $topRated = Game::with(['category', 'platforms'])
            ->orderByDesc('rating')
            ->limit(6)
            ->get();

        return view('home', [
            'games' => $games,
            'categories' => Category::withCount('games')->get(),
            'featured' => $featured,
            'topRated' => $topRated,
        ]);
    }

    public function show(int $id): View
    {
        $game = Game::with(['category', 'platforms'])->findOrFail($id);

        return view('game-detail', [
            'game' => $game,
            'id' => $game->id,
        ]);
    }

    public function create(): View
    {
        return view('games.create', [
            'categories' => Category::all(),
            'platforms' => Platform::all(),
        ]);
    }

    public function store(StoreGameRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $game = Game::create(Arr::except($validated, 'platform_ids'));
        $game->platforms()->sync($validated['platform_ids'] ?? []);

        return redirect()
            ->route('games.show', $game)
            ->with('success', 'Jeu créé !');
    }

    public function edit(Game $game): View
    {
        return view('games.edit', [
            'game' => $game,
            'categories' => Category::all(),
            'platforms' => Platform::all(),
        ]);
    }

    public function update(UpdateGameRequest $request, Game $game): RedirectResponse
    {
        $validated = $request->validated();

        $game->update(Arr::except($validated, 'platform_ids'));
        $game->platforms()->sync($validated['platform_ids'] ?? []);

        return redirect()
            ->route('games.show', $game)
            ->with('success', 'Jeu mis à jour !');
    }

    public function destroy(Game $game): RedirectResponse
    {
        $game->platforms()->detach();
        $game->delete();

        return redirect()
            ->route('home')
            ->with('success', 'Jeu supprimé !');
    }
}
