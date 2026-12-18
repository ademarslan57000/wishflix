@extends('layouts.app')

@section('title', 'Accueil')

@section('styles')
    @vite('resources/css/home.css')
@endsection

@section('content')
    <main class="wishflix-main" id="contenu-principal">
        @if ($featured)
            <section class="hero wishflix-hero" aria-labelledby="hero-title">
                <figure class="wishflix-hero__backdrop">
                    <img
                        src="{{ $featured->cover_url }}"
                        alt="Image de couverture de {{ $featured->title }}"
                        width="1600"
                        height="900"
                    />
                </figure>
                <div class="wishflix-hero__veil" aria-hidden="true"></div>

                <div class="hero-content wishflix-hero__content">
                    <div class="wishflix-hero__text">
                        <p class="wishflix-hero__kicker">Nouveaute WishFlix</p>
                        <div class="wishflix-hero__meta">
                            <span class="badge badge-primary">A la une</span>
                            <span class="badge badge-ghost">{{ $featured->category->name }}</span>
                            @if ($featured->platforms->isNotEmpty())
                                <span class="badge badge-outline">{{ $featured->platforms->pluck('name')->join(', ') }}</span>
                            @endif
                        </div>

                        <h1 id="hero-title" class="wishflix-hero__title">
                            {{ $featured->title }}
                        </h1>
                        <p class="wishflix-hero__description">
                            {{ $featured->synopsis }}
                        </p>
                        <p class="wishflix-hero__details">
                            {{ $featured->release_year }} | {{ $featured->rating }}/5 | {{ $featured->playtime_hours }}h de jeu
                        </p>

                        <div class="wishflix-hero__actions">
                            <a class="btn btn-primary btn-lg" href="{{ route('games.show', $featured->id) }}">
                                Voir la fiche
                            </a>
                            <button type="button" class="btn btn-outline btn-lg">
                                Ajouter a la wishlist
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <section class="wish-section" aria-labelledby="top-rated-title">
            <header class="wish-section__header">
                <div>
                    <h2 class="wish-section__title" id="top-rated-title">
                        Mieux notés
                    </h2>
                    <p class="wish-section__subtitle">
                        Les valeurs sûres du catalogue
                    </p>
                </div>
            </header>

            <div class="wish-section__content">
                <div class="wish-home__grid">
                    @foreach ($topRated as $game)
                        <article class="card movie-card game-card" aria-label="Jeu {{ $game->title }}">
                            <figure class="game-card__cover">
                                <img
                                    src="{{ $game->cover_url }}"
                                    alt="Affiche de {{ $game->title }}"
                                    width="300"
                                    height="450"
                                />
                            </figure>

                            <div class="card-body game-card__body">
                                <div class="game-card__badges">
                                    <span class="badge badge-secondary">{{ $game->category->name }}</span>
                                    <span class="badge badge-success">
                                        {{ $game->status === 'released' ? 'Disponible' : $game->status }}
                                    </span>
                                </div>

                                <h3 class="card-title game-card__title">{{ $game->title }}</h3>
                                <p class="game-card__meta">
                                    {{ $game->release_year }}
                                    @if ($game->platforms->isNotEmpty())
                                        - {{ $game->platforms->pluck('name')->join(', ') }}
                                    @endif
                                </p>

                                <div class="game-card__rating" aria-label="Note moyenne">
                                    <span class="game-card__rating-value">{{ $game->rating }}</span>
                                    <span class="game-card__rating-max">/5</span>
                                </div>

                                <p class="game-card__synopsis">{{ $game->synopsis }}</p>

                                <div class="card-actions game-card__actions">
                                    <a class="btn btn-sm btn-ghost" href="{{ route('games.show', $game->id) }}">
                                        Details
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline">Wishlist</button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="wish-section" aria-labelledby="catalogue-title">
            <header class="wish-section__header">
                <div>
                    <h2 class="wish-section__title" id="catalogue-title">
                        Catalogue
                    </h2>
                    <p class="wish-section__subtitle">
                        Filtres, navigation et cards dynamiques
                    </p>
                </div>
                <div class="wish-section__actions">
                    <form method="GET" action="{{ route('home') }}" class="wish-home__filters">
                        <label class="form-control wish-home__search" for="game-search">
                            <span class="label-text">Rechercher</span>
                            <input
                                id="game-search"
                                type="search"
                                name="search"
                                value="{{ request('search') }}"
                                class="input input-bordered"
                                placeholder="Titre ou mot-cle"
                            />
                        </label>

                        <label class="form-control" for="game-category">
                            <span class="label-text">Categorie</span>
                            <select id="game-category" name="category" class="select select-bordered">
                                <option value="">Toutes</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                                        {{ $category->name }} ({{ $category->games_count }})
                                    </option>
                                @endforeach
                            </select>
                        </label>

                        <button type="submit" class="btn btn-primary">Filtrer</button>
                        <a href="{{ route('home') }}" class="btn btn-ghost">Réinitialiser</a>
                        <button type="button" class="btn btn-secondary">
                            Disponibles uniquement
                        </button>
                    </form>
                </div>
            </header>

            <div class="wish-section__stats">
                <div class="stats shadow wish-home__stats" role="group" aria-label="Statistiques catalogue">
                    <div class="stat">
                        <div class="stat-title">Jeux trouvés</div>
                        <div class="stat-value text-primary">{{ $games->total() }}</div>
                    </div>

                    <div class="stat">
                        <div class="stat-title">Affichés sur cette page</div>
                        <div class="stat-value text-secondary">{{ $games->count() }}</div>
                    </div>

                    <div class="stat">
                        <div class="stat-title">Ma wishlist</div>
                        <div class="stat-value text-accent">3</div>
                    </div>
                </div>
            </div>

            <div class="wish-section__content">
                <div class="wish-home__grid">
                    @forelse ($games as $game)
                        <article class="card movie-card game-card" aria-label="Jeu {{ $game->title }}">
                            <figure class="game-card__cover">
                                <img
                                    src="{{ $game->cover_url }}"
                                    alt="Affiche de {{ $game->title }}"
                                    width="300"
                                    height="450"
                                />
                            </figure>

                            <div class="card-body game-card__body">
                                <div class="game-card__badges">
                                    <span class="badge badge-secondary">{{ $game->category->name }}</span>
                                    <span class="badge badge-success">
                                        {{ $game->status === 'released' ? 'Disponible' : $game->status }}
                                    </span>
                                </div>

                                <h3 class="card-title game-card__title">{{ $game->title }}</h3>
                                <p class="game-card__meta">
                                    {{ $game->release_year }}
                                    @if ($game->platforms->isNotEmpty())
                                        - {{ $game->platforms->pluck('name')->join(', ') }}
                                    @endif
                                </p>

                                <div class="game-card__rating" aria-label="Note moyenne">
                                    <span class="game-card__rating-value">{{ $game->rating }}</span>
                                    <span class="game-card__rating-max">/5</span>
                                </div>

                                <p class="game-card__synopsis">{{ $game->synopsis }}</p>

                                <div class="card-actions game-card__actions">
                                    <a class="btn btn-sm btn-ghost" href="{{ route('games.show', $game->id) }}">
                                        Details
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline">Wishlist</button>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p>Aucun jeu ne correspond à votre recherche.</p>
                    @endforelse
                </div>

                <div class="flex justify-center my-8">
                    {{ $games->links() }}
                </div>
            </div>
        </section>
    </main>
@endsection
