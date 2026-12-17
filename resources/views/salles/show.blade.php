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

        @can('gererParcours', $salle)
            <x-salle.gestion-parcours :salle="$salle" :disponibles="$sallesAjoutables" />
        @endcan
        @can('create', App\Models\Salle::class)
            <a href="{{ route('salles.create') }}">Créer une salle</a>
        @endcan
        @can('update', $salle)
            <a href="{{ route('salles.edit', $salle) }}">Modifier cette salle</a>
        @endcan
        @if (session('erreur'))
            <p class="erreur">{{ session('erreur') }}</p>
        @endif
        @can('update', $salle)
            @if ($salle->entree)
                <p><strong>Cette salle est la salle d'entrée.</strong></p>
            @else
                <form
                        action="{{ route('salles.definir-entree', $salle) }}"
                        method="POST"
                        onsubmit="return confirm('Définir cette salle comme salle d\'entrée ? L\'entrée actuelle sera désactivée.');"
                >
                    @csrf
                    @method('PATCH')
                    <button type="submit">Définir comme salle d'entrée</button>
                </form>
            @endif
        @endcan
        @if (session('error'))
            <p class="erreur">{{ session('error') }}</p>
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
