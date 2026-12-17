{{--
    Une étape d'un <x-mc.form :etapes="[…]">, affichée quand on clique sur l'onglet du même id.
    Usage : <x-mc.etape id="plan"> …champs… </x-mc.etape>
--}}
@props(['id'])

<div {{ $attributes->class(['mc-etape']) }} id="etape-{{ $id }}" role="tabpanel" aria-labelledby="onglet-{{ $id }}">
    {{ $slot }}
</div>
