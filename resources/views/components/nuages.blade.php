{{--
    Nuages qui dérivent dans le ciel (images de resources/images/accueil/nuages/).
    Usage : <x-nuages/> dans une section en position: relative; overflow: hidden.
    Chaque nuage : numéro du fichier, hauteur (% du ciel), largeur, durée et décalage de l'animation.
--}}
@foreach ([
    ['01', 6,  '38vw', 90, 0],
    ['04', 18, '24vw', 70, -25],
    ['07', 30, '30vw', 110, -60],
    ['02', 12, '20vw', 60, -40],
    ['09', 42, '34vw', 100, -15],
    ['06', 24, '16vw', 80, -70],
] as [$num, $haut, $largeur, $duree, $decalage])
    <img src="{{ Vite::asset("resources/images/accueil/nuages/nuage-$num.svg") }}" alt="" aria-hidden="true"
         class="mc-nuage-img"
         style="top: {{ $haut }}%; --largeur: {{ $largeur }}; animation-duration: {{ $duree }}s; animation-delay: {{ $decalage }}s;">
@endforeach
