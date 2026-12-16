@extends("layout.app")

@section("contenu")
    <h1>Modifier « {{ $oeuvre->nom }} »</h1>

    {{-- enctype obligatoire pour les fichiers ; @method('PUT') car HTML ne connaît que GET/POST --}}
    <form action="{{ route('oeuvres.update', $oeuvre) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- old('nom', $oeuvre->nom) : la valeur saisie après une erreur, SINON la valeur actuelle --}}
        <div>
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom', $oeuvre->nom) }}" maxlength="100" required>
            @error('nom') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="theme">Thème</label>
            <input type="text" id="theme" name="theme" value="{{ old('theme', $oeuvre->theme) }}" maxlength="50" required>
            @error('theme') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="auteur">Auteur</label>
            <input type="text" id="auteur" name="auteur" value="{{ old('auteur', $oeuvre->auteur) }}" maxlength="100" required>
            @error('auteur') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="description">Information</label>
            <textarea id="description" name="description" rows="5" required>{{ old('description', $oeuvre->description) }}</textarea>
            @error('description') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="date_creation">Date de création de l'œuvre</label>
            {{-- Un champ type="date" attend le format AAAA-MM-JJ --}}
            <input type="date" id="date_creation" name="date_creation"
                   value="{{ old('date_creation', $oeuvre->date_creation?->format('Y-m-d')) }}">
            @error('date_creation') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <p>Image actuelle :</p>
            <img src="{{ \Illuminate\Support\Facades\Storage::url($oeuvre->media_url) }}" alt="{{ $oeuvre->nom }}" width="200">
            <label for="media">Nouvelle image (laisser vide pour garder l'actuelle)</label>
            <input type="file" id="media" name="media" accept="image/*">
            @error('media') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <p>Miniature actuelle :</p>
            <img src="{{ \Illuminate\Support\Facades\Storage::url($oeuvre->thumbnail_url) }}" alt="Miniature de {{ $oeuvre->nom }}" width="80">
            <label for="thumbnail">Nouvelle miniature (laisser vide pour garder l'actuelle)</label>
            <input type="file" id="thumbnail" name="thumbnail" accept="image/*">
            @error('thumbnail') <p class="erreur">{{ $message }}</p> @enderror
        </div>
        @include('oeuvres.champ-tags', ['tagsCoches' => $oeuvre->tags->pluck('id')->all()])

        <button type="submit">Enregistrer les modifications</button>
        <a href="{{ route('oeuvres.show', $oeuvre) }}">Annuler</a>
    </form>
@endsection