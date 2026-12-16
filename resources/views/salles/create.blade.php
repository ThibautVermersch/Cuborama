@extends("layout.app")

@section("contenu")
    <h1>Créer une salle</h1>

    {{-- Message affiché après une création réussie --}}
    @if (session('success'))
        <p class="message-succes">{{ session('success') }}</p>
    @endif

    {{-- enctype="multipart/form-data" est OBLIGATOIRE pour envoyer le plan --}}
    <form action="{{ route('salles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" maxlength="100" required>
            @error('nom') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="theme">Thème</label>
            <input type="text" id="theme" name="theme" value="{{ old('theme') }}" maxlength="50" required>
            @error('theme') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
            @error('description') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="plan">Plan de la salle (image de fond)</label>
            <input type="file" id="plan" name="plan" accept="image/*" required>
            @error('plan') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <fieldset>
            <legend>Salles suivantes dans le parcours (facultatif)</legend>

            @forelse ($salles as $autre)
                <label>
                    <input
                            type="checkbox"
                            name="suivantes[]"
                            value="{{ $autre->id }}"
                            @checked(in_array($autre->id, old('suivantes', [])))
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
            <legend>Œuvres à exposer dans cette salle (facultatif)</legend>
            <p>
                Seules les œuvres qui ne sont dans aucune salle sont proposées.
                Pour chaque œuvre cochée, indiquez sa position en pixels sur le plan.
            </p>

            @error('oeuvres') <p class="erreur">{{ $message }}</p> @enderror

            @forelse ($oeuvresLibres as $oeuvre)
                <div>
                    <label>
                        <input
                                type="checkbox"
                                name="oeuvres[{{ $oeuvre->id }}][ajouter]"
                                value="1"
                                @checked(old("oeuvres.{$oeuvre->id}.ajouter"))
                        >
                        <img src="{{ $oeuvre->thumbnail_url }}" alt="" width="50">
                        {{ $oeuvre->nom }}
                    </label>

                    <label>
                        X
                        <input
                                type="number"
                                min="0"
                                name="oeuvres[{{ $oeuvre->id }}][coord_x]"
                                value="{{ old("oeuvres.{$oeuvre->id}.coord_x") }}"
                        >
                    </label>

                    <label>
                        Y
                        <input
                                type="number"
                                min="0"
                                name="oeuvres[{{ $oeuvre->id }}][coord_y]"
                                value="{{ old("oeuvres.{$oeuvre->id}.coord_y") }}"
                        >
                    </label>

                    @error("oeuvres.{$oeuvre->id}.coord_x") <p class="erreur">{{ $message }}</p> @enderror
                    @error("oeuvres.{$oeuvre->id}.coord_y") <p class="erreur">{{ $message }}</p> @enderror
                </div>
            @empty
                <p>Aucune œuvre disponible : toutes sont déjà exposées dans une salle.</p>
            @endforelse
        </fieldset>

        <button type="submit">Créer la salle</button>
    </form>
@endsection