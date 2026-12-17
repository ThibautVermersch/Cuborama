{{--
    Salle de la dimension Nether (incluse par salles/show.blade.php quand $salle->dimension === 'nether').
    Décor : ciel rouge sombre, braises, lueur de lave, forteresse au loin et ghast qui dérive
    (images de resources/images/nether/ressources/).
    Chaque œuvre est posée sur sa propre île, les îles s'alignent de gauche à droite et restent fixes
    (copies fixes de resources/images/nether/iles-fixes/, voir scripts/generer-iles-fixes.py).
    En bas, les mêmes portails et la même gestion que les autres dimensions.
--}}
@php
    // Pour chaque île (640 × 480) : hauteur du dessus (en % depuis le haut) et centre de la partie
    // plate (en % depuis la gauche), mesurés sur l'image, pour y poser le tableau.
    $iles = [
        '01-Ruisseau.webp'    => [35.8, 45],
        '02-Prairie.webp'     => [35.8, 55],
        '03-Source.webp'      => [35.6, 56],
        '04-Corniche.webp'    => [34.6, 41],
        '05-Jumelles.webp'    => [34.6, 49.5],
        '06-Vallon.webp'      => [34.5, 55],
        '07-Chute.webp'       => [35.0, 49],
        '08-Coquelicots.webp' => [33.6, 40],
        '09-Torrent.webp'     => [36.0, 51.5],
    ];
    $nomsIles = array_keys($iles);   // dans l'ordre : 01, 02, 03… puis on recommence

    $oeuvres = $salle->oeuvres->sortBy('nom')->values();
@endphp

<section class="aether nether">
    {{-- Décor --}}
    <img src="{{ Vite::asset('resources/images/nether/ressources/forteresse-pont.webp') }}" alt="" aria-hidden="true"
         class="nether-decor nether-decor--pont">
    <img src="{{ Vite::asset('resources/images/nether/ressources/forteresse-tour.webp') }}" alt="" aria-hidden="true"
         class="nether-decor nether-decor--tour">
    <span class="nether-ghast" aria-hidden="true">
        <img src="{{ Vite::asset('resources/images/nether/ressources/ghast.webp') }}" alt="">
    </span>
    @for ($i = 1; $i <= 14; $i++)
        <span class="nether-braise" style="--i: {{ $i }}" aria-hidden="true"></span>
    @endfor

    {{-- Présentation de la salle --}}
    <div class="aether-bienvenue salle-titre">
        <p class="salle-titre__theme">{{ $salle->theme }}</p>
        <h1 class="aether-bienvenue__titre">{{ $salle->nom }}</h1>
        <p>{{ strip_tags($salle->description) }}</p>
        @if ($oeuvres->isNotEmpty())
            <p class="salle-titre__aide">Cliquez sur un tableau pour découvrir l'œuvre.</p>
        @endif
    </div>

    {{-- Les œuvres : une île par œuvre --}}
    @if ($oeuvres->isNotEmpty())
        <ul class="salle-iles">
            @foreach ($oeuvres as $i => $oeuvre)
                @php
                    $fichier = $nomsIles[$i % count($nomsIles)];
                    [$dessus, $centre] = $iles[$fichier];
                @endphp
                <li class="salle-ile" style="--dessus: {{ $dessus }}%; --centre: {{ $centre }}%; --j: {{ $i }};">
                    <div class="salle-ile__scene">
                        <img src="{{ Vite::asset('resources/images/nether/iles-fixes/' . $fichier) }}" alt="" aria-hidden="true"
                             class="salle-ile__image" loading="lazy">
                        <a href="{{ route('oeuvres.show', $oeuvre) }}" class="salle-tableau"
                           title="{{ $oeuvre->nom }} — {{ $oeuvre->auteur }}">
                            <img src="{{ Storage::url($oeuvre->thumbnail_url) }}" alt="{{ $oeuvre->nom }}" loading="lazy">
                        </a>
                    </div>
                    <p class="salle-ile__legende">
                        <strong>{{ $oeuvre->nom }}</strong>
                        <span>{{ $oeuvre->auteur }}</span>
                    </p>
                </li>
            @endforeach
        </ul>
    @else
        <p class="aether-alerte salle-vide">Aucune œuvre n'est exposée dans cette salle pour le moment.</p>
    @endif

    @include('salles.partials.gestion')

    @include('salles.partials.sorties', ['ileSocle' => 'resources/images/nether/iles-fixes/05-Jumelles.webp'])
</section>

@include('salles.partials.traversee')
