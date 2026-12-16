@extends("layout.app")

@section("contenu")
    <section class="admin-tags">
        <h1>Gestion des tags</h1>

        @if (session('success'))
            <p class="message-succes">{{ session('success') }}</p>
        @endif

        {{-- ----- Ajouter un tag ----- --}}
        <form action="{{ route('tags.store') }}" method="POST" class="admin-tags__ajout">
            @csrf
            <label for="intitule">Nouveau tag</label>
            <input type="text" id="intitule" name="intitule" value="{{ old('intitule') }}" maxlength="20" required>
            <button type="submit">Ajouter</button>
        </form>
        @error('intitule') <p class="erreur">{{ $message }}</p> @enderror

        {{-- ----- Liste des tags ----- --}}
        @if ($tags->isEmpty())
            <p>Aucun tag pour le moment.</p>
        @else
            <table class="admin-tags__table">
                <thead>
                <tr>
                    <th>Tag</th>
                    <th>Œuvres</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($tags as $tag)
                    <tr>
                        <td><span class="tag">{{ $tag->intitule }}</span></td>
                        <td>{{ $tag->oeuvres_count }}</td>
                        <td class="admin-tags__actions">
                            <a href="{{ route('tags.edit', $tag) }}">Modifier</a>

                            <form action="{{ route('tags.destroy', $tag) }}" method="POST"
                                  onsubmit="return confirm(@js(
                                          'Supprimer le tag « ' . $tag->intitule . ' » ?'
                                          . ($tag->oeuvres_count > 0 ? ' Il sera retiré de ' . $tag->oeuvres_count . ' œuvre(s).' : '')
                                      ))">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </section>
@endsection