{{--
    Envoi d'une image avec aperçu de l'image actuelle (et de la nouvelle avant envoi).
    Usage : <x-form.avatar name="avatar" label="Avatar" :src="$user->avatarUrl()" bag="updateProfileInformation" />
    Le <x-form> parent doit avoir l'attribut "files".
--}}
@props([
    'name',
    'label',
    'src' => null,
    'bag' => 'default',
])

@php($id = $attributes->get('id', $name))

<div class="form-field form-avatar">
    <img src="{{ $src }}" alt="Avatar actuel" class="avatar avatar-lg" id="{{ $id }}-preview">

    <div>
        <label for="{{ $id }}">{{ $label }}</label>
        <input type="file" name="{{ $name }}" id="{{ $id }}" accept="image/*"
               onchange="if (this.files[0]) document.getElementById('{{ $id }}-preview').src = URL.createObjectURL(this.files[0])"
               {{ $attributes->except('id')->class(['form-input', 'is-invalid' => $errors->getBag($bag)->has($name)]) }}>
        <p class="form-hint">JPG, PNG, GIF ou WebP, 2 Mo maximum.</p>

        @error($name, $bag)
            <p class="form-error">{{ $message }}</p>
        @enderror
    </div>
</div>
