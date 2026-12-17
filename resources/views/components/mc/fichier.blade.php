{{--
    Envoi de fichier Minecraft : bouton en pierre "Parcourir…" + champ noir qui affiche le nom du fichier
    (comme la maquette 05-creation-oeuvre.svg). Le <x-mc.form> parent doit avoir l'attribut "files".
    Usage : <x-mc.fichier name="image" label="Image de l'œuvre" accept="image/*" required />
    - apercu : url de l'image actuelle, affichée dans un cadre et remplacée par la nouvelle avant l'envoi
    - grand  : grande zone noire d'aperçu sous le bouton (maquette 03-2-plan.svg), vide tant
               qu'aucune image n'est choisie
--}}
@props([
    'name',
    'label',
    'aide' => null,
    'apercu' => null,
    'grand' => false,
    'bag' => 'default',
])

@php
    $id = $attributes->get('id', $name);
    $erreur = $errors->getBag($bag)->has($name);
    $avecApercu = $apercu || $grand;
@endphp

<div class="mc-champ">
    <span class="mc-champ__label" id="{{ $id }}-label">{{ $label }}</span>

    @if ($apercu && ! $grand)
        <img src="{{ $apercu }}" alt="Image actuelle" class="mc-fichier__apercu" id="{{ $id }}-apercu">
    @endif

    <label for="{{ $id }}" class="mc-fichier">
        <span class="mc-bouton-svg mc-fichier__bouton">Parcourir…</span>
        <span @class(['mc-input', 'mc-fichier__nom', 'mc-input--erreur' => $erreur]) id="{{ $id }}-nom">Aucun fichier choisi</span>
        <input type="file" name="{{ $name }}" id="{{ $id }}" aria-labelledby="{{ $id }}-label"
               @if ($erreur) aria-invalid="true" aria-describedby="{{ $id }}-erreur" @endif
               {{-- window.URL et pas URL : dans un onchange="…", "URL" désigne document.URL (une simple chaîne) --}}
               onchange="document.getElementById('{{ $id }}-nom').textContent = this.files[0] ? this.files[0].name : 'Aucun fichier choisi';
                         @if ($avecApercu) if (this.files[0]) { const img = document.getElementById('{{ $id }}-apercu'); img.src = window.URL.createObjectURL(this.files[0]); img.hidden = false; } @endif"
               {{ $attributes->except('id')->class(['mc-fichier__input']) }}>
    </label>

    @if ($grand)
        <div class="mc-input mc-textarea mc-fichier__zone">
            <img src="{{ $apercu }}" alt="Aperçu" id="{{ $id }}-apercu" @if (! $apercu) hidden @endif>
        </div>
    @endif

    @if ($aide)
        <p class="mc-champ__aide">{{ $aide }}</p>
    @endif

    @error($name, $bag)
        <p class="mc-champ__erreur" id="{{ $id }}-erreur">{{ $message }}</p>
    @enderror
</div>
