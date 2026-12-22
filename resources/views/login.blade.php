@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<section class="wish-login">
  <div class="card wish-login__card">
    <div class="card-body">
      <h1 class="card-title">Connexion</h1>

      <form method="POST" action="{{ route('login') }}" class="wish-login__form">
        @csrf

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Email</legend>
          <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            class="input w-full"
            required
            autofocus
          />
          @error('email')
            <p class="label text-error">{{ $message }}</p>
          @enderror
        </fieldset>

        <fieldset class="fieldset">
          <legend class="fieldset-legend">Mot de passe</legend>
          <input
            id="password"
            type="password"
            name="password"
            class="input w-full"
            required
          />
        </fieldset>

        <label class="label">
          <input type="checkbox" name="remember" value="1" class="checkbox" />
          Se souvenir de moi
        </label>

        <button class="btn btn-primary" type="submit">Se connecter</button>
      </form>
    </div>
  </div>
</section>
@endsection
