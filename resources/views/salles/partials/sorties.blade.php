{{--
    Bas de page d'une salle à décor : un portail par destination, chacun posé sur une île,
    et la traversée animée (zoom dans le portail puis voile).
    Vers une salle de l'End : le portail de l'End vu de dessus, à compléter avec les yeux de l'Ender.
    Usage : @include('salles.partials.sorties', ['ileSocle' => 'resources/images/aether/iles/05-Jumelles.svg'])
    - ileSocle : île sous les portails (image 4:3 dont le dessus est à ~35 % de la hauteur)
--}}
@php
    // Image du portail selon la dimension de la salle d'arrivée (l'End a son propre portail, plus bas)
    $portails = [
        'aether' => 'resources/images/accueil/aether.webp',
        'nether' => 'resources/images/aether/nether.webp',
    ];
    $portailPar = fn ($s) => $portails[$s->dimension] ?? $portails['nether'];

    // Les salles sans dimension ont chacune un portail d'une autre couleur (calculée à partir de
    // leur id, donc toujours la même pour une salle) : on fait tourner les couleurs du portail du Nether.
    // Pas de 137° (« angle d'or ») : deux salles qui se suivent ont des couleurs bien différentes ;
    // on évite les teintes trop proches du violet d'origine (± 30°).
    $couleurPar = fn ($s) => in_array($s->dimension, ['aether', 'nether'])
        ? null
        : 'filter: hue-rotate(' . (($s->id * 137) % 300 + 30) . 'deg) saturate(1.3);';
@endphp

{{--
    Destinations :
    - en cours de parcours : les salles suivantes définies par l'admin ;
    - en fin de parcours (aucune salle suivante) : toutes les autres salles de l'exposition,
      pour pouvoir continuer la visite, plus le retour à la salle d'entrée.
--}}
@php
    $finDeParcours = $salle->suivantes->isEmpty();
    $destinations = $finDeParcours
        ? App\Models\Salle::where('id', '!=', $salle->id)->where('entree', false)->orderBy('nom')->get()
        : $salle->suivantes;
    $plusieurs = $destinations->count() + ($finDeParcours ? 1 : 0) > 1;
@endphp

<div class="aether-sortie">
    @if (! $finDeParcours)
        <p class="aether-sortie__message">
            @if ($destinations->count() === 1)
                Traversez le portail pour rejoindre la salle {{ $destinations->first()->nom }}
            @else
                Choisissez un portail pour continuer la visite
            @endif
        </p>
    @elseif ($destinations->isNotEmpty())
        <p class="aether-sortie__message">Fin du parcours : choisissez un portail pour visiter une autre salle</p>
    @else
        <p class="aether-sortie__message">Vous êtes arrivé au bout du parcours.</p>
    @endif
    <span class="aether-sortie__fleche" aria-hidden="true">▼</span>

    <div @class(['aether-sorties', 'aether-sorties--plusieurs' => $plusieurs])>
        @foreach ($destinations as $destination)
            @if ($destination->dimension === 'end')
                <div class="aether-socle-end">
                    <x-portail-end :href="route('salles.show', $destination)" :nom="$destination->nom" />
                    @if ($plusieurs)
                        <p class="aether-socle__nom">{{ $destination->nom }}</p>
                    @endif
                </div>
                @continue
            @endif
            <div class="aether-socle">
                <a href="{{ route('salles.show', $destination) }}" class="aether-portail" data-portail>
                    <img src="{{ Vite::asset($portailPar($destination)) }}" alt="Portail vers la salle {{ $destination->nom }}"
                         @if ($couleurPar($destination)) style="{{ $couleurPar($destination) }}" @endif>
                </a>
                <img src="{{ Vite::asset($ileSocle) }}" alt="" aria-hidden="true"
                     class="aether-socle__ile">
                @if ($plusieurs)
                    <p class="aether-socle__nom">{{ $destination->nom }}</p>
                @endif
            </div>
        @endforeach

        @if ($finDeParcours)
            {{-- Et toujours le retour à la salle d'entrée --}}
            <div class="aether-socle">
                <a href="{{ route('salles.entree') }}" class="aether-portail" data-portail>
                    <img src="{{ Vite::asset($portails['aether']) }}" alt="Portail de retour vers la salle d'entrée">
                </a>
                <img src="{{ Vite::asset($ileSocle) }}" alt="" aria-hidden="true"
                     class="aether-socle__ile">
                <p class="aether-socle__nom">Retour à l'entrée</p>
            </div>
        @endif
    </div>
</div>
