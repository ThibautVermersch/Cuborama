{{--
    Champ de formulaire avec label et message d'erreur.
    Usage : <x-form.input name="name" label="Nom" :value="$user->name" bag="updateProfileInformation" required />
    - bag : sac d'erreurs à lire (Fortify utilise "updateProfileInformation" et "updatePassword")
    Les autres attributs (required, autocomplete, placeholder…) sont transmis à l'<input>.
--}}
@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'bag' => 'default',
])

@php
    $id = $attributes->get('id', $name);
    // On ne réaffiche jamais un mot de passe.
    $valeur = $type === 'password' ? null : old($name, $value);
@endphp

<div class="form-field">
    <label for="{{ $id }}">{{ $label }}</label>

    <input type="{{ $type }}" name="{{ $name }}" id="{{ $id }}"
           @if (! is_null($valeur)) value="{{ $valeur }}" @endif
           @error($name, $bag) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
           {{ $attributes->except('id')->class(['form-input', 'is-invalid' => $errors->getBag($bag)->has($name)]) }}>

    @error($name, $bag)
        <p class="form-error" id="{{ $id }}-error">{{ $message }}</p>
    @enderror
</div>
