{{--
    Case à cocher Minecraft (case-vide.svg / case-cochee.svg).
    Usage : <x-mc.checkbox name="tags[]" :value="$tag->id" :label="$tag->nom" :checked="in_array($tag->id, $choisis)" />
    Contenu riche (miniature…) : mettre le contenu entre les balises au lieu de "label".
    Pour une grille de cases, les mettre dans <div class="mc-cases"> … </div>.
--}}
@props([
    'name',
    'label' => null,
    'value' => 1,
    'checked' => false,
])

@php($id = $attributes->get('id', trim(str_replace(['[]', '[', ']'], ['', '-', ''], $name), '-') . '-' . $value))

<label for="{{ $id }}" class="mc-case">
    <input type="checkbox" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}"
           @checked($checked)
           {{ $attributes->except('id')->class(['mc-case__input']) }}>
    <span class="mc-case__texte">{{ $slot->isEmpty() ? $label : $slot }}</span>
</label>
