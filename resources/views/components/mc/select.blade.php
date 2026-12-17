{{--
    Liste déroulante Minecraft (même cadre que champ.svg, petite flèche pixel à droite).
    Usage :
    <x-mc.select name="note" label="Note" :options="[1 => '1 ★', 2 => '2 ★']" :value="$commentaire->note" />
    - options     : tableau valeur => texte
    - placeholder : première option vide (facultatif)
--}}
@props([
    'name',
    'label',
    'options' => [],
    'value' => null,
    'placeholder' => null,
    'aide' => null,
    'bag' => 'default',
])

@php
    // "oeuvres[5][coord_x]" -> "oeuvres.5.coord_x" pour old() et les erreurs ; id sans crochets
    $cle = trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.');
    $id = $attributes->get('id', str_replace('.', '-', $cle));
    $choisi = (string) old($cle, $value);
    $erreur = $errors->getBag($bag)->has($cle);
@endphp

<div class="mc-champ">
    <label for="{{ $id }}" class="mc-champ__label">{{ $label }}</label>

    <select name="{{ $name }}" id="{{ $id }}"
            @if ($erreur) aria-invalid="true" aria-describedby="{{ $id }}-erreur" @endif
            {{ $attributes->except('id')->class(['mc-input', 'mc-select', 'mc-input--erreur' => $erreur]) }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $valeur => $texte)
            <option value="{{ $valeur }}" @selected($choisi === (string) $valeur)>{{ $texte }}</option>
        @endforeach
    </select>

    @if ($aide)
        <p class="mc-champ__aide">{{ $aide }}</p>
    @endif

    @error($cle, $bag)
        <p class="mc-champ__erreur" id="{{ $id }}-erreur">{{ $message }}</p>
    @enderror
</div>
