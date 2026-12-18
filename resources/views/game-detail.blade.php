@extends('layouts.app')

@section('title', $game['title'])

@section('styles')
    @vite('resources/css/game-detail.css')
@endsection

@section('content')

      <main class="wishflix-main" id="contenu-principal">
        <section class="wish-detail">
          <figure class="wish-detail__backdrop">
            <img
              src="https://via.assets.so/game.png?id=1&q=95&w=1600&h=900&fit=cover"
              alt="Image de couverture de The Witcher 3"
              width="1600"
              height="900"
            />
          </figure>

          <div class="wish-detail__veil" aria-hidden="true"></div>

          <div class="wish-detail__content">
            <a class="btn btn-ghost btn-sm" href="/">Retour au catalogue</a>

            <p class="wish-detail__kicker">Fiche jeu</p>
            <h1 class="wish-detail__title">The Witcher 3</h1>

            <div class="wish-detail__meta">
              <span class="badge badge-primary">RPG</span>
              <span class="badge badge-outline">2015</span>
              <span class="badge badge-ghost">PC, PS5, Xbox</span>
            </div>

            <p class="wish-detail__description">
              Incarnez Geralt de Riv, un chasseur de monstres professionnel,
              dans un monde ouvert fantastique rempli de quêtes épiques et de
              choix moraux difficiles.
            </p>

            <ul class="wish-detail__facts" aria-label="Informations sur le jeu">
              <li>
                <strong>Note:</strong>
                4.8/5
              </li>
              <li>
                <strong>Duree:</strong>
                100h de jeu
              </li>
              <li>
                <strong>Etat:</strong>
                Disponible
              </li>
            </ul>

            <div class="wish-detail__actions">
              <button class="btn btn-secondary">Ajouter a la wishlist</button>
              <a class="btn btn-outline" href="wishlist.html"
                >Voir ma wishlist</a
              >
            </div>
          </div>
        </section>
      </main>

@endsection