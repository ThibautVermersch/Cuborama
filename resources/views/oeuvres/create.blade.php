@extends("layout.app")

@section("contenu")
    <h1>Créer une œuvre</h1>

    {{-- Message affiché après une création réussie --}}
    @if (session('success'))
        <p class="message-succes">{{ session('success') }}</p>
    @endif

    {{-- enctype="multipart/form-data" est OBLIGATOIRE pour envoyer des fichiers --}}
    <form action="{{ route('oeuvres.store') }}" method="POST" enctype="multipart/form-data">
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
            <label for="auteur">Auteur</label>
            <input type="text" id="auteur" name="auteur" value="{{ old('auteur') }}" maxlength="100" required>
            @error('auteur') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            {{-- Le ticket l'appelle "information", la colonne s'appelle "description" --}}
            <label for="description">Information</label>
            <textarea id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
            @error('description') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="date_creation">Date de création de l'œuvre (facultatif)</label>
            <input type="date" id="date_creation" name="date_creation" value="{{ old('date_creation') }}">
            @error('date_creation') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="media">Image</label>
            <input type="file" id="media" name="media" accept="image/*" required>
            @error('media') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="thumbnail">Miniature</label>
            <input type="file" id="thumbnail" name="thumbnail" accept="image/*" required>
            @error('thumbnail') <p class="erreur">{{ $message }}</p> @enderror
        </div>
        @include('oeuvres.champ-tags')
        <button type="submit">Créer l'œuvre</button>
    </form>
@endsection