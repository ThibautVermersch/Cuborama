@extends("layout.app")

@section("contenu")
    <h1>Modifier la salle « {{ $salle->nom }} »</h1>

    @php
        // Après une erreur de validation on reprend la saisie, sinon l'état en base.
        // (old('suivantes', défaut) renverrait le défaut si tout était décoché.)
        $saisieEnCours   = session()->hasOldInput();
        $suivantesCochees = $saisieEnCours ? old('suivantes', []) : $salle->suivantes->pluck('id')->all();
    @endphp

    {{-- multipart nécessaire pour le plan ; @method('PUT') car un formulaire HTML ne sait faire que GET/POST --}}
    <form action="{{ route('salles.update', $salle) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom', $salle->nom) }}" maxlength="100" required>
            @error('nom') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="theme">Thème</label>
            <input type="text" id="theme" name="theme" value="{{ old('theme', $salle->theme) }}" maxlength="50" required>
            @error('theme') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" required>{{ old('description', $salle->description) }}</textarea>
            @error('description') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <p>Plan actuel :</p>
            <img src="{{ $salle->plan_url }}" alt="Plan actuel de la salle {{ $salle->nom }}" width="300">

            <label for="plan">Remplacer le plan (facultatif)</label>
            <input type="file" id="plan" name="plan" accept="image/*">
            @error('plan') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <fieldset>
            <legend>Salles suivantes dans le parcours</legend>

            @forelse ($salles as $autre)
                <label>
                    <input
                            type="checkbox"
                            name="suivantes[]"
                            value="{{ $autre->id }}"
                            @checked(in_array($autre->id, $suivantesCochees))
                    >
                    {{ $autre->nom }}
                </label>
            @empty
                <p>Aucune autre salle n'existe pour l'instant.</p>
            @endforelse

            @error('suivantes') <p class="erreur">{{ $message }}</p> @enderror
            @error('suivantes.*') <p class="erreur">{{ $message }}</p> @enderror
        </fieldset>

        <fieldset>
            <legend>Œuvres exposées dans cette salle</legend>
            <p>
                Décochez une œuvre pour la retirer de la salle (elle redeviendra disponible).
                Pour chaque œuvre cochée, indiquez sa position en pixels sur le plan.
            </p>

            @error('oeuvres') <p class="erreur">{{ $message }}</p> @enderror

            @forelse ($oeuvresDisponibles as $oeuvre)
                @php
                    $dansCetteSalle = $oeuvre->salle_id === $salle->id;
                    $cochee = $saisieEnCours
                        ? (bool) old("oeuvres.{$oeuvre->id}.ajouter")
                        : $dansCetteSalle;
                @endphp

                <div>
                    <label>
                        <input
                                type="checkbox"
                                name="oeuvres[{{ $oeuvre->id }}][ajouter]"
                                value="1"
                                @checked($cochee)
                        >
                        <img src="{{ $oeuvre->thumbnail_url }}" alt="" width="50">
                        {{ $oeuvre->nom }}
                        @if ($dansCetteSalle) <em>(dans cette salle)</em> @endif
                    </label>

                    <label>
                        X
                        <input
                                type="number"
                                min="0"
                                name="oeuvres[{{ $oeuvre->id }}][coord_x]"
                                value="{{ old("oeuvres.{$oeuvre->id}.coord_x", $oeuvre->coord_x) }}"
                        >
                    </label>

                    <label>
                        Y
                        <input
                                type="number"
                                min="0"
                                name="oeuvres[{{ $oeuvre->id }}][coord_y]"
                                value="{{ old("oeuvres.{$oeuvre->id}.coord_y", $oeuvre->coord_y) }}"
                        >
                    </label>

                    @error("oeuvres.{$oeuvre->id}.coord_x") <p class="erreur">{{ $message }}</p> @enderror
                    @error("oeuvres.{$oeuvre->id}.coord_y") <p class="erreur">{{ $message }}</p> @enderror
                </div>
            @empty
                <p>Aucune œuvre disponible.</p>
            @endforelse
        </fieldset>

        <button type="submit">Enregistrer les modifications</button>
        <a href="{{ route('salles.show', $salle) }}">Annuler</a>
    </form>
@endsection