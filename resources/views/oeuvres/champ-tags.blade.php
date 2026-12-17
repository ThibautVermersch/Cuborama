{{--
    Cases à cocher des tags, utilisées par les formulaires de création ET de modification.
    Variables attendues :
      - $tags       : tous les tags (envoyés par le contrôleur)
      - $tagsCoches : ids des tags déjà associés (facultatif, vide à la création)
--}}
@php
    // Après une erreur de validation, on garde ce que l'utilisateur avait coché
    $tagsCoches = old('tags', $tagsCoches ?? []);
@endphp

<fieldset class="champ-tags">
    <legend>Tags</legend>

    @forelse ($tags as $tag)
        <label class="champ-tags__tag">
            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                    @checked(in_array($tag->id, $tagsCoches))>
            {{ $tag->intitule }}
        </label>
    @empty
        <p class="aide">
            Aucun tag n'existe encore.
            @can('viewAny', App\Models\Tag::class)
                <a href="{{ route('tags.index') }}">Créer des tags</a>
            @endcan
        </p>
    @endforelse

    @error('tags') <p class="erreur">{{ $message }}</p> @enderror
    @error('tags.*') <p class="erreur">{{ $message }}</p> @enderror
</fieldset>