@extends('layout.app')

@section('contenu')
    <div class="salle">
        <p class="salle-theme">{{ $salle->theme }}</p>
        <h1>{{ $salle->nom }}</h1>
        <p>{{ strip_tags($salle->description) }}</p>

        <section class="salle-section">
            <h2>Plan de la salle</h2>

            {{-- Plan du ticket #11 : œuvres placées en % (coord_x, coord_y) --}}
            @include('oeuvres.plan', ['salle' => $salle])
        </section>

        <x-salle.navigation :salles="$salle->suivantes" />
        @can('update', $salle)
            <a href="{{ route('salles.edit', $salle) }}">Modifier cette salle</a>
        @endcan
    </div>
@endsection
