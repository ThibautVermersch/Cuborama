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

<x-mc.groupe titre="Tags" :erreurs="['tags', 'tags.*']">
    @if ($tags->isEmpty())
        <p class="mc-champ__aide">
            Aucun tag n'existe encore.
            @can('viewAny', App\Models\Tag::class)
                <a href="{{ route('tags.index') }}">Créer des tags</a>
            @endcan
        </p>
    @else
        <div class="mc-cases">
            @foreach ($tags as $tag)
                <x-mc.checkbox name="tags[]" :value="$tag->id" :label="$tag->intitule"
                               :checked="in_array($tag->id, $tagsCoches)" />
            @endforeach
        </div>
    @endif
</x-mc.groupe>
