@extends('layouts.app')

@section('title', 'Page introuvable')

@section('styles')
    @vite('resources/css/404.css')
@endsection

@section('content')
    <!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>WishFlix - Page non trouvée</title>
    <link
      href="https://cdn.jsdelivr.net/npm/daisyui@5"
      rel="stylesheet"
      type="text/css"
    />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="app.css" />
    <link rel="stylesheet" href="404.css" />
  </head>
  <body>
    <div class="wishflix-shell">
      <header
        class="navbar wishflix-shell__navbar"
        aria-label="Navigation principale"
      >
        <div class="navbar-start">
          <a class="wishflix-shell__brand" href="/">WishFlix</a>
          <span class="wishflix-shell__tagline">Gaming catalog</span>
        </div>

        <nav
          class="navbar-center wishflix-shell__menu"
          aria-label="Liens principaux"
        >
          <a class="wishflix-shell__link" href="/"> Accueil </a>
          <a class="wishflix-shell__link" href="wishlist.html">
            Wishlist
            <span class="badge badge-secondary badge-sm">3</span>
          </a>
        </nav>

        <div class="navbar-end wishflix-shell__user">
          <span class="wishflix-shell__user-label">Invité</span>
          <a class="btn btn-primary btn-sm" href="login.html">Se connecter</a>
        </div>
      </header>

      <main class="wishflix-main" id="contenu-principal">
        <section class="wish-not-found" aria-labelledby="not-found-title">
          <h1 id="not-found-title">404</h1>
          <p>Oups, cette page n existe pas.</p>
          <a class="btn btn-primary" href="/">Retourner au catalogue</a>
        </section>
      </main>

      <footer class="wishflix-footer" aria-label="Pied de page">
        <p class="wishflix-footer__text">WishFlix - Gaming Catalog</p>
      </footer>
    </div>
  </body>
</html>

@endsection
