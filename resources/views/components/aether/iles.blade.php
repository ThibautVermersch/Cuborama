{{--
    Îles flottantes de l'Aether, tirées au hasard à chaque visite
    (copies fixes de resources/images/aether/iles-fixes/, beaucoup plus légères à afficher que
    les îles animées ; voir scripts/generer-iles-fixes.py). Elles alternent à gauche et à droite,
    réparties sur toute la hauteur, avec une taille et un flottement différents.
    Usage : <x-aether.iles :nombre="6" :exclure="['05-Jumelles.svg']"/> dans une section en position: relative.
    - exclure : îles déjà utilisées ailleurs sur la page (pour ne pas les voir en double)
--}}
@props(['nombre' => 6, 'exclure' => []])

@php
    $fichiers = collect(glob(resource_path('images/aether/iles-fixes/*.svg')))
        ->map(fn ($chemin) => basename($chemin))
        ->reject(fn ($fichier) => in_array($fichier, $exclure))
        ->shuffle()
        ->take($nombre)
        ->values();

    $iles = $fichiers->map(function ($fichier, $i) use ($fichiers) {
        $tranche = 100 / max($fichiers->count(), 1);
        return [
            'fichier' => $fichier,
            'cote'    => $i % 2 === 0 ? 'left' : 'right',
            'haut'    => round($i * $tranche + random_int(0, (int) ($tranche * 0.5)), 1),   // % de la hauteur
            'bord'    => random_int(-4, 6),                                                // % depuis le bord
            'largeur' => random_int(18, 28),                                               // vw
            'duree'   => random_int(60, 110) / 10,                                         // s
            'delai'   => -random_int(0, 80) / 10,                                          // s
        ];
    });
@endphp

@foreach ($iles as $ile)
    <img src="{{ Vite::asset('resources/images/aether/iles-fixes/' . $ile['fichier']) }}" alt="" aria-hidden="true"
         class="aether-ile"
         style="top: {{ $ile['haut'] }}%; {{ $ile['cote'] }}: {{ $ile['bord'] }}%; --largeur: {{ $ile['largeur'] }}vw;
                animation-duration: {{ $ile['duree'] }}s; animation-delay: {{ $ile['delai'] }}s;">
@endforeach
