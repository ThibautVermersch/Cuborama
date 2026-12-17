{{--
    Zone de texte Minecraft (description.svg).
    Usage : <x-mc.textarea name="description" label="Description" :value="$salle->description" rows="5" required />
--}}
@props([
    'name',
    'label',
    'value' => null,
    'aide' => null,
    'bag' => 'default',
])

@php
    // "oeuvres[5][coord_x]" -> "oeuvres.5.coord_x" pour old() et les erreurs ; id sans crochets
    $cle = trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.');
    $id = $attributes->get('id', str_replace('.', '-', $cle));
    $erreur = $errors->getBag($bag)->has($cle);
@endphp

<div class="mc-champ">
    <label for="{{ $id }}" class="mc-champ__label">{{ $label }}</label>

    <textarea name="{{ $name }}" id="{{ $id }}"
              @if ($erreur) aria-invalid="true" aria-describedby="{{ $id }}-erreur" @endif
              {{ $attributes->except('id')->merge(['rows' => 5])->class(['mc-input', 'mc-textarea', 'mc-input--erreur' => $erreur]) }}>{{ old($cle, $value) }}</textarea>

    @if ($aide)
        <p class="mc-champ__aide">{{ $aide }}</p>
    @endif

    @error($cle, $bag)
        <p class="mc-champ__erreur" id="{{ $id }}-erreur">{{ $message }}</p>
    @enderror
</div>
