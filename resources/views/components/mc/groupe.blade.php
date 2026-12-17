{{--
    Groupe de champs (fieldset) avec un titre, pour les cases à cocher ou des champs liés.
    Usage :
    <x-mc.groupe titre="Tags" aide="Cochez un ou plusieurs tags." :erreurs="['tags', 'tags.*']">
        <div class="mc-cases"> … </div>
    </x-mc.groupe>
    - erreurs : clés des erreurs de validation à afficher sous le groupe
--}}
@props([
    'titre',
    'aide' => null,
    'erreurs' => [],
])

<fieldset {{ $attributes->class(['mc-groupe']) }}>
    <legend class="mc-champ__label">{{ $titre }}</legend>

    @if ($aide)
        <p class="mc-champ__aide">{{ $aide }}</p>
    @endif

    {{ $slot }}

    @foreach ((array) $erreurs as $cle)
        @error($cle)
            <p class="mc-champ__erreur">{{ $message }}</p>
        @enderror
    @endforeach
</fieldset>
