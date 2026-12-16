@extends('layout.app')

@section('contenu')
    <div class="salle">
        <p class="salle-theme">{{ $salle->theme }}</p>
        <h1>{{ $salle->nom }}</h1>
        <p>{{ strip_tags($salle->description) }}</p>

        <section class="salle-section">
            <h2>Œuvres ({{ $salle->oeuvres->count() }})</h2>

            @if ($salle->oeuvres->isEmpty())
                <p class="vide">Aucune œuvre n'est exposée dans cette salle pour le moment.</p>
            @else
                <ul class="grille-oeuvres">
                    @foreach ($salle->oeuvres as $oeuvre)
                        <li class="carte-oeuvre">
                            <img src="{{ asset('storage/' . $oeuvre->thumbnail_url) }}" alt="{{ $oeuvre->nom }}" loading="lazy">
                            <p>{{ $oeuvre->nom }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        @if ($salle->suivantes->isNotEmpty())
            <section class="salle-section">
                <h2>Continuer la visite</h2>
                <ul class="salles-suivantes">
                    @foreach ($salle->suivantes as $suivante)
                        <li><a href="{{ route('salles.show', $suivante) }}" class="btn">{{ $suivante->nom }} &rarr;</a></li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
@endsection
