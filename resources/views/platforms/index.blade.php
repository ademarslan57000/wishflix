@extends('layouts.app')

@section('title', 'Plateformes')

@section('content')
<section class="max-w-3xl mx-auto py-6 px-4">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Plateformes</h1>
        <a href="{{ route('platforms.create') }}" class="btn btn-primary btn-sm">
            Nouvelle plateforme
        </a>
    </div>

    <div class="overflow-x-auto bg-base-200 rounded-box shadow">
        <table class="table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Jeux</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($platforms as $platform)
                    <tr>
                        <td>{{ $platform->name }}</td>
                        <td><span class="badge badge-ghost">{{ $platform->games_count }}</span></td>
                        <td class="flex justify-end gap-2">
                            <a href="{{ route('platforms.edit', $platform) }}" class="btn btn-sm btn-outline">
                                Modifier
                            </a>
                            <form method="POST" action="{{ route('platforms.destroy', $platform) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-error">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center opacity-70">Aucune plateforme.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
