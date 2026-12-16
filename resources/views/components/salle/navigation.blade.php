@props(['salles'])

@if ($salles->isNotEmpty())
    <nav class="salle-navigation" aria-label="Salles suivantes">
        <h2>Salles suivantes</h2>
        <ul>
            @foreach ($salles as $suivante)
                <li>
                    <a href="{{ route('salles.show', $suivante) }}">{{ $suivante->nom }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
@endif