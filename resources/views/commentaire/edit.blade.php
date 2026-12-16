@extends("layout.app")

@section("contenu")
    <h1>Modifier le commentaire</h1>

    <form action="{{ route('commentaires.update', $commentaire) }}" method="POST" class="form-commentaire">
        @csrf
        @method('PUT')

        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="{{ old('titre', $commentaire->titre) }}" maxlength="100" required>
            @error('titre') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="note">Note</label>
            <select id="note" name="note" required>
                @for ($i = 5; $i >= 0; $i--)
                    <option value="{{ $i }}" @selected((string) old('note', $commentaire->note ?? 5) === (string) $i)>
                        {{ $i }}/5
                    </option>
                @endfor
            </select>
            @error('note') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="contenu">Commentaire</label>
            <textarea id="contenu" name="contenu" rows="6" required>{{ old('contenu', $commentaire->contenu) }}</textarea>
            <p class="aide">Balises autorisées : &lt;b&gt; &lt;i&gt; &lt;u&gt; &lt;p&gt; &lt;ul&gt; &lt;li&gt; &lt;br&gt;</p>
            @error('contenu') <p class="erreur">{{ $message }}</p> @enderror
        </div>

        <button type="submit">Enregistrer</button>
        <a href="{{ route('oeuvres.show', $commentaire->oeuvre_id) }}#commentaires">Annuler</a>
    </form>
@endsection