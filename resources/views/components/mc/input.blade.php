{{--
    Champ texte Minecraft (champ.svg, champ-focus.svg au focus).
    Usage : <x-mc.input name="nom" label="Nom de la salle" :value="$salle->nom" required />
    - aide : petit texte gris sous le champ (facultatif)
    - bag  : sac d'erreurs à lire (Fortify : "updateProfileInformation", "updatePassword")
    - court : champ étroit (coordonnee.svg), pour un nombre ou une coordonnée
    Les autres attributs (required, placeholder, min, max…) sont transmis à l'<input>.
--}}
@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'aide' => null,
    'bag' => 'default',
    'court' => false,
])

@php
    // "oeuvres[5][coord_x]" -> "oeuvres.5.coord_x" pour old() et les erreurs ; id sans crochets
    $cle = trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.');
    $id = $attributes->get('id', str_replace('.', '-', $cle));
    // On ne réaffiche jamais un mot de passe.
    $valeur = $type === 'password' ? null : old($cle, $value);
    $erreur = $errors->getBag($bag)->has($cle);
@endphp

<div class="mc-champ">
    <label for="{{ $id }}" class="mc-champ__label">{{ $label }}</label>

    <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}"
           @if (! is_null($valeur)) value="{{ $valeur }}" @endif
           @if ($erreur) aria-invalid="true" aria-describedby="{{ $id }}-erreur" @endif
           {{ $attributes->except('id')->class(['mc-input', 'mc-input--court' => $court, 'mc-input--erreur' => $erreur]) }}>

    @if ($aide)
        <p class="mc-champ__aide">{{ $aide }}</p>
    @endif

    @error($cle, $bag)
        <p class="mc-champ__erreur" id="{{ $id }}-erreur">{{ $message }}</p>
    @enderror
</div>
