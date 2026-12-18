@extends('layouts.app')

@section('title', 'Modifier la catégorie')

@section('content')
<section class="max-w-lg mx-auto py-6 px-4">
    <div class="card bg-base-200 shadow-xl">
        <div class="card-body">
            <h1 class="card-title text-2xl">Modifier la catégorie</h1>

            <form method="POST" action="{{ route('categories.update', $category) }}" class="grid gap-3">
                @csrf
                @method('PUT')

                <fieldset class="fieldset">
                    <legend class="fieldset-legend">Nom</legend>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" class="input w-full" />
                    @error('name')
                        <p class="label text-error">{{ $message }}</p>
                    @enderror
                </fieldset>

                <div class="card-actions justify-end mt-2">
                    <a href="{{ route('categories.index') }}" class="btn btn-ghost">Annuler</a>
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
