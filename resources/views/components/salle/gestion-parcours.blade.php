@props(['salle', 'disponibles'])

<section aria-labelledby="titre-parcours">
    <h2 id="titre-parcours">Gérer le parcours</h2>

    <h3>Salles suivantes actuelles</h3>
    @forelse ($salle->suivantes as $suivante)
        <form
                action="{{ route('salles.suivantes.destroy', [$salle, $suivante]) }}"
                method="POST"
        >
            @csrf
            @method('DELETE')
            <span>{{ $suivante->nom }}</span>
            <button type="submit">Retirer</button>
        </form>
    @empty
        <p>Aucune salle suivante : cette salle est la fin du parcours.</p>
    @endforelse

    <h3>Ajouter une salle suivante</h3>
    @if ($disponibles->isNotEmpty())
        <form action="{{ route('salles.suivantes.store', $salle) }}" method="POST">
            @csrf

            <label for="suivante_id">Salle</label>
            <select id="suivante_id" name="suivante_id" required>
                <option value="">— Choisir une salle —</option>
                @foreach ($disponibles as $autre)
                    <option value="{{ $autre->id }}">{{ $autre->nom }}</option>
                @endforeach
            </select>

            <button type="submit">Ajouter</button>

            @error('suivante_id') <p class="erreur">{{ $message }}</p> @enderror
        </form>
    @else
        <p>Toutes les autres salles sont déjà dans le parcours.</p>
    @endif
</section>