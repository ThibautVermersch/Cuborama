{{--
    Onglets en haut de l'écran (mêmes couleurs que onglets-creation.svg : barre grise, onglet actif
    plus sombre et plus haut avec un trait blanc dessous).
    Usage : <x-mc.onglets :onglets="['Créer une salle' => route('salles.create'), 'Plan de la salle' => '#']" actif="Créer une salle" />
    - onglets : tableau texte => lien
    - actif   : texte de l'onglet courant
--}}
@props([
    'onglets' => [],
    'actif' => null,
])

<nav class="mc-onglets" aria-label="Étapes du formulaire">
    @foreach ($onglets as $texte => $lien)
        <a href="{{ $lien }}" @class(['mc-onglet', 'mc-onglet--actif' => $texte === $actif])
           @if ($texte === $actif) aria-current="page" @endif>{{ $texte }}</a>
    @endforeach
</nav>
