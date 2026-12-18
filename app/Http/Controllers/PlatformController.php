<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePlatformRequest;
use App\Http\Requests\UpdatePlatformRequest;
use App\Models\Platform;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PlatformController extends Controller
{
    public function index(): View
    {
        return view('platforms.index', [
            'platforms' => Platform::withCount('games')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('platforms.create');
    }

    public function store(StorePlatformRequest $request): RedirectResponse
    {
        Platform::create($request->validated());

        return redirect()
            ->route('platforms.index')
            ->with('success', 'Plateforme créée !');
    }

    public function edit(Platform $platform): View
    {
        return view('platforms.edit', [
            'platform' => $platform,
        ]);
    }

    public function update(UpdatePlatformRequest $request, Platform $platform): RedirectResponse
    {
        $platform->update($request->validated());

        return redirect()
            ->route('platforms.index')
            ->with('success', 'Plateforme mise à jour !');
    }

    public function destroy(Platform $platform): RedirectResponse
    {
        $platform->games()->detach();
        $platform->delete();

        return redirect()
            ->route('platforms.index')
            ->with('success', 'Plateforme supprimée !');
    }
}
