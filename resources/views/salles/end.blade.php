{{--
    Salle de la dimension End (incluse par salles/show.blade.php quand $salle->dimension === 'end').
    Décor : ciel noir étoilé, bateau de l'End qui flotte et dragon qui traverse la salle
    (images de resources/images/end/).
    Comme dans le Nether, chaque œuvre est posée sur sa propre île, alignées de gauche à droite
    et fixes (copies fixes de resources/images/end/iles-fixes/, voir scripts/generer-iles-fixes.py).
    En bas, la même gestion et les mêmes portails que les autres dimensions.
--}}
@php
    // Pour chaque île (600 × 450) : hauteur du dessus (en % depuis le haut) et centre de la partie
    // plate (en % depuis la gauche), mesurés sur l'image, pour y poser le tableau.
    $iles = [
        '01-Chorus.webp'      => [37.6, 53],
        '02-Cristal.webp'     => [37.6, 50],
        '03-Archipel.webp'    => [37.6, 53],
        '04-Jumelles.webp'    => [37.6, 49.5],
        '05-Ruines.webp'      => [37.6, 52],
        '06-Jardin.webp'      => [37.3, 46],
        '07-Obsidienne.webp'  => [37.3, 49.5],
        '08-Plateau.webp'     => [37.6, 50.5],
        '09-Sanctuaire.webp'  => [37.6, 53],
    ];
    $nomsIles = array_keys($iles);   // dans l'ordre : 01, 02, 03… puis on recommence

    $oeuvres = $salle->oeuvres->sortBy('nom')->values();
@endphp

<section class="aether end">
    {{-- Décor --}}
    <span class="end-etoiles" aria-hidden="true"></span>
    <img src="{{ Vite::asset('resources/images/end/Bateau-Dragon-flottant.webp') }}" alt="" aria-hidden="true"
         class="end-bateau">
    <span class="end-dragon" aria-hidden="true">
        <img src="{{ Vite::asset('resources/images/end/Dragon-leger.webp') }}" alt="">
    </span>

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
                <li class="salle-ile" style="--dessus: {{ $dessus }}%; --centre: {{ $centre }}%;">
                    <div class="salle-ile__scene">
                        <img src="{{ Vite::asset('resources/images/end/iles-fixes/' . $fichier) }}" alt="" aria-hidden="true"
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

    @include('salles.partials.sorties', ['ileSocle' => 'resources/images/end/iles-fixes/04-Jumelles.webp'])
</section>

@include('salles.partials.traversee')
