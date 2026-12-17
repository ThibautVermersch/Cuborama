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

        <x-salle.navigation :suivantes="$salle->suivantes" :precedentes="$salle->precedentes" />
        @can('create', App\Models\Salle::class)
            <a href="{{ route('salles.create') }}">Créer une salle</a>
        @endcan
        @can('update', $salle)
            <a href="{{ route('salles.edit', $salle) }}">Modifier cette salle</a>
        @endcan
        @if (session('erreur'))
            <p class="erreur">{{ session('erreur') }}</p>
        @endif
        @can('delete', $salle)
            @unless ($salle->entree)
                <form
                        action="{{ route('salles.destroy', $salle) }}"
                        method="POST"
                        onsubmit="return confirm('Supprimer définitivement cette salle ? Ses œuvres ne seront pas supprimées.');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer cette salle</button>
                </form>
            @endunless
        @endcan
    </div>
@endsection
