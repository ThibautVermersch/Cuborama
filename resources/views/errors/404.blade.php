{{--
    Page d'erreur 404 : affichée automatiquement par Laravel quand une page n'existe pas.
--}}
@extends('layout.app', ['title' => 'Page introuvable'])

@section('contenu')
    <section class="mc-404">
        {{-- Particules violettes qui s'échappent du portail --}}
        @for ($i = 1; $i <= 12; $i++)
            <span class="mc-404__particule" style="--i: {{ $i }}" aria-hidden="true"></span>
        @endfor

        <img src="{{ Vite::asset('resources/images/portail-404.webp') }}" alt="Un portail en ruine, cassé et éteint" class="mc-404__portail">

        <div class="mc-404__texte">
            <p class="mc-404__code">404</p>
            <h1>Vous êtes tombé dans le mauvais portail&nbsp;!</h1>
            <p>Ce portail est cassé : la page que vous cherchez n'existe pas ou a été déplacée.</p>

            <a href="{{ route('accueil') }}" class="mc-bouton">Retour à l'accueil</a>
        </div>
    </section>
@endsection
