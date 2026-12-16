@extends('layout.app')

@section('contenu')
    <div class="accueil">
        @if (session('erreur'))
            <p class="alert alert-erreur" role="alert">{{ session('erreur') }}</p>
        @endif

        {{-- Présentation --}}
        <section class="accueil-hero">
            <img src="{{ Vite::asset('resources/images/logo.jpg') }}" alt="Logo de la {{ config('app.name') }}" class="accueil-logo">

            <h1>{{ config('app.name') }}</h1>
            <p class="accueil-accroche">
                Une exposition d'images de synthèse à parcourir depuis chez vous :
                fractales, images 3D, lancer de rayons et créations d'intelligence artificielle.
            </p>

            @if ($visiteOuverte)
                <a href="{{ route('visite.demarrer') }}" class="btn btn-lg">Démarrer la visite &rarr;</a>
            @else
                <p class="vide">La visite ouvrira bientôt.</p>
            @endif

            <p class="accueil-chiffres">
                {{ $nbSalles }} {{ Str::plural('salle', $nbSalles) }}
                · {{ $nbOeuvres }} {{ Str::plural('œuvre', $nbOeuvres) }}
            </p>
        </section>

        {{-- Fonctionnement de la galerie --}}
        <section class="accueil-etapes">
            <article>
                <h2>Parcourez les salles</h2>
                <p>Entrez par la première salle puis choisissez votre chemin : chaque salle mène à d'autres.</p>
            </article>
            <article>
                <h2>Donnez votre avis</h2>
                <p>Connectez-vous pour aimer les œuvres et laisser des commentaires.</p>
            </article>
            <article>
                <h2>Exposez vos créations</h2>
                <p>La salle Outdoor est ouverte aux visiteurs qui veulent faire découvrir de nouveaux artistes.</p>
            </article>
        </section>
    </div>
@endsection
