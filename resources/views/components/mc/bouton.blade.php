{{--
    Bouton en pierre Minecraft (04-bouton.svg, bouton-survol.svg au survol, bouton-appuye.svg au clic,
    bouton-inactif.svg quand il est désactivé).
    Usage :
    <x-mc.bouton type="submit">Créer la salle</x-mc.bouton>
    <x-mc.bouton :href="route('profil.show')">Annuler</x-mc.bouton>   (lien qui ressemble à un bouton)
    <x-mc.bouton type="submit" disabled>Bientôt</x-mc.bouton>
    - large : prend toute la largeur (comme le gros bouton en bas de 05-creation-oeuvre.svg)
--}}
@props([
    'href' => null,
    'type' => 'button',
    'large' => false,
])

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class(['mc-bouton-svg', 'mc-bouton-svg--large' => $large]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class(['mc-bouton-svg', 'mc-bouton-svg--large' => $large]) }}>{{ $slot }}</button>
@endif
