@extends("layout.app")

@section("contenu")
    <section class="admin-tags">
        <h1>Modifier le tag « {{ $tag->intitule }} »</h1>

        <form action="{{ route('tags.update', $tag) }}" method="POST" class="admin-tags__ajout">
            @csrf
            @method('PUT')
            <label for="intitule">Intitulé</label>
            <input type="text" id="intitule" name="intitule" value="{{ old('intitule', $tag->intitule) }}" maxlength="20" required>
            <button type="submit">Enregistrer</button>
            <a href="{{ route('tags.index') }}">Annuler</a>
        </form>
        @error('intitule') <p class="erreur">{{ $message }}</p> @enderror
    </section>
@endsection