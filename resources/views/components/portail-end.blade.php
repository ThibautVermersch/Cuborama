{{--
    Portail de l'End vu de dessus, comme dans le jeu (images de resources/images/nether/portail-end/).
    - Au chargement, les yeux de l'Ender déjà posés suivent un des motifs (motif-01 à motif-05.svg), tiré au hasard.
    - Un clic sur un cadre vide y pose un œil (on ne peut pas l'enlever, comme dans le jeu).
    - Quand les 12 cadres ont leur œil, le portail s'allume (champ d'étoiles) et on peut sauter dedans :
      la traversée est celle des autres portails (data-portail, voir salles/partials/traversee).
    Usage : <x-portail-end :href="route('salles.show', $salle)" :nom="$salle->nom" />
--}}
@props(['href', 'nom'])

@php
    $dossier = 'resources/images/nether/portail-end/';

    // Motif de départ : liste des yeux (1 à 12) présents dans un motif-XX.svg tiré au hasard
    $motifs = glob(resource_path('images/nether/portail-end/motif-*.svg'));
    $motif = $motifs ? $motifs[array_rand($motifs)] : null;
    preg_match_all('/id="oeil-(\d+)"/', $motif ? file_get_contents($motif) : '', $trouves);
    $yeux = array_map('intval', $trouves[1]);

    // Les 12 cadres (vue de dessus, image de 80 × 80) : 3 par côté, chacun fait 16 × 16.
    // Côté haut (cadres 1-3), droit (4-6), bas (7-9), gauche (10-12), comme dans 02-complet.svg.
    $cadres = [];
    for ($i = 1; $i <= 12; $i++) {
        $cote = intdiv($i - 1, 3);
        $tx = 16 + 16 * (($i - 1) % 3);
        [$x, $y] = match ($cote) {
            0 => [$tx, 0],
            1 => [64, $tx],
            2 => [64 - $tx, 64],
            3 => [0, 64 - $tx],
        };
        $cadres[$i] = ['x' => $x / 80 * 100, 'y' => $y / 80 * 100, 'rotation' => 90 * $cote, 'oeil' => in_array($i, $yeux)];
    }
    $poses = count($yeux);
@endphp

<div class="portail-end @if ($poses === 12) portail-end--actif @endif" data-portail-end>
    <div class="portail-end__cadre-general">
        <img src="{{ Vite::asset($dossier . '01-vide.svg') }}" alt="" aria-hidden="true" class="portail-end__socles">

        {{-- Le passage (centre) : un champ d'étoiles quand le portail est actif --}}
        <a href="{{ $href }}" class="portail-end__passage" data-portail
           aria-label="Sauter dans le portail de l'End vers la salle {{ $nom }}"
           @if ($poses < 12) aria-disabled="true" tabindex="-1" @endif>
            <img src="{{ Vite::asset($dossier . '04-fond-etoile.svg') }}" alt="">
        </a>

        @foreach ($cadres as $i => $cadre)
            <button type="button" class="portail-end__oeil-cadre"
                    style="left: {{ $cadre['x'] }}%; top: {{ $cadre['y'] }}%; --rotation: {{ $cadre['rotation'] }}deg;"
                    data-oeil="{{ $cadre['oeil'] ? 'oui' : 'non' }}"
                    aria-label="Cadre {{ $i }} : {{ $cadre['oeil'] ? 'œil posé' : 'poser un œil de l\'Ender' }}"
                    @disabled($cadre['oeil'])>
                <img src="{{ Vite::asset($dossier . '03-oeil.svg') }}" alt="" class="portail-end__oeil">
            </button>
        @endforeach
    </div>

    <p class="portail-end__compteur" aria-live="polite">
        @if ($poses === 12)
            Le portail est activé : sautez dedans !
        @else
            Yeux de l'Ender : <span data-compteur>{{ $poses }}</span> / 12 — cliquez sur les cadres vides
        @endif
    </p>
</div>

@once
    <script>
        // Poser les yeux de l'Ender, puis activer le portail quand les 12 sont là.
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-portail-end]').forEach((portail) => {
                const cadres = [...portail.querySelectorAll('.portail-end__oeil-cadre')];
                const passage = portail.querySelector('.portail-end__passage');
                const compteur = portail.querySelector('.portail-end__compteur');

                // Passage inactif : le clic ne fait rien tant que le portail n'est pas allumé
                passage.addEventListener('click', (e) => {
                    if (!portail.classList.contains('portail-end--actif')) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                    }
                }, true);

                cadres.forEach((cadre, i) => {
                    cadre.addEventListener('click', () => {
                        if (cadre.dataset.oeil === 'oui') return;
                        cadre.dataset.oeil = 'oui';
                        cadre.disabled = true;
                        cadre.setAttribute('aria-label', `Cadre ${i + 1} : œil posé`);

                        const poses = cadres.filter((c) => c.dataset.oeil === 'oui').length;
                        if (poses < 12) {
                            compteur.querySelector('[data-compteur]').textContent = poses;
                            return;
                        }

                        // Les 12 yeux sont posés : le portail s'allume
                        portail.classList.add('portail-end--actif');
                        passage.removeAttribute('aria-disabled');
                        passage.removeAttribute('tabindex');
                        compteur.textContent = 'Le portail est activé : sautez dedans !';
                    });
                });
            });
        });
    </script>
@endonce
