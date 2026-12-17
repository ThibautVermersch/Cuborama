@props(['suivantes', 'precedentes'])

<nav aria-label="Parcours de l'exposition">

    @if ($precedentes->isNotEmpty())
        <div>
            <h2>Salle précédente</h2>
            <ul>
                @foreach ($precedentes as $precedente)
                    <li>
                        <a href="{{ route('salles.show', $precedente) }}">← {{ $precedente->nom }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <div>
        @if ($suivantes->isNotEmpty())
            <h2>Continuer la visite</h2>
            <ul>
                @foreach ($suivantes as $suivante)
                    <li>
                        <a href="{{ route('salles.show', $suivante) }}">{{ $suivante->nom }} →</a>
                    </li>
                @endforeach
            </ul>
        @else
            <p>Vous êtes arrivé au bout du parcours.</p>
            <a href="{{ route('salles.entree') }}">Retourner à l'entrée</a>
        @endif
    </div>

</nav>