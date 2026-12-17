{{--
    Formulaire façon écran "Créer un nouveau monde" de Minecraft : fond de terre assombri,
    titre centré, onglets facultatifs, champs noirs et boutons en pierre (SVG de resources/images/formulaire/SVG).

    Usage simple :
    <x-mc.form :action="route('oeuvres.store')" titre="Créer une œuvre" files>
        <x-mc.input name="nom" label="Nom" required />

        <x-slot:actions>
            <x-mc.bouton :href="url()->previous()">Annuler</x-mc.bouton>
            <x-mc.bouton type="submit">Créer</x-mc.bouton>
        </x-slot:actions>
    </x-mc.form>

    Usage en étapes (onglets en haut, une section par onglet, maquettes 03-1 / 03-2 / 03-3) :
    <x-mc.form :action="route('salles.store')" files annuler="/profil"
               :etapes="['infos' => 'Créer une salle', 'plan' => 'Plan de la salle']">
        <x-mc.etape id="infos"> …champs… </x-mc.etape>
        <x-mc.etape id="plan"> …champs… </x-mc.etape>

        <x-slot:actions>
            <x-mc.bouton type="submit">Créer la salle</x-mc.bouton>   (affiché à la dernière étape)
        </x-slot:actions>
    </x-mc.form>
    Les boutons "Précédent" / "Suivant" sont ajoutés tout seuls. Sans JavaScript, toutes les
    étapes s'affichent l'une sous l'autre et le formulaire marche quand même.

    - method  : GET, POST, PUT, PATCH ou DELETE (les 3 derniers sont simulés avec @method)
    - files   : ajoute enctype="multipart/form-data"
    - titre   : titre affiché en haut de l'écran (facultatif)
    - message : message de succès affiché sous le titre (facultatif, ex. session('success'))
    - etapes  : tableau id => texte de l'onglet (facultatif)
    - annuler : lien du bouton "Annuler" affiché à la première étape (facultatif)
--}}
@props([
    'action',
    'method' => 'POST',
    'files' => false,
    'titre' => null,
    'message' => null,
    'etapes' => [],
    'annuler' => null,
])

@php
    $method = strtoupper($method);
    $htmlMethod = $method === 'GET' ? 'GET' : 'POST';
    $idEcran = 'mc-ecran-' . Str::random(6);
@endphp

<section class="mc-ecran" id="{{ $idEcran }}">
    @if ($etapes)
        {{-- Onglets : chaque onglet affiche la section du même id --}}
        <div class="mc-onglets mc-onglets--etapes" role="tablist">
            @foreach ($etapes as $cle => $texte)
                <button type="button" class="mc-onglet" role="tab" data-cible="{{ $cle }}"
                        id="onglet-{{ $cle }}" aria-controls="etape-{{ $cle }}">{{ $texte }}</button>
            @endforeach
        </div>
    @endif

    @isset($onglets)
        {{ $onglets }}
    @endisset

    <form action="{{ $action }}" method="{{ $htmlMethod }}"
          @if ($files) enctype="multipart/form-data" @endif
          {{ $attributes->merge(['class' => 'mc-form']) }}>
        @if ($method !== 'GET')
            @csrf
        @endif
        @if (! in_array($method, ['GET', 'POST']))
            @method($method)
        @endif

        @if ($titre)
            <h1 class="mc-form__titre">{{ $titre }}</h1>
        @endif

        @if ($message)
            <p class="mc-form__message" role="status">{{ $message }}</p>
        @endif

        <div class="mc-form__champs">
            {{ $slot }}
        </div>

        @if ($etapes)
            <div class="mc-form__actions">
                @if ($annuler)
                    <x-mc.bouton :href="$annuler" data-mc-annuler>Annuler</x-mc.bouton>
                @endif
                <x-mc.bouton data-mc-precedent hidden>Précédent</x-mc.bouton>
                <x-mc.bouton data-mc-suivant hidden>Suivant</x-mc.bouton>
                @isset($actions)
                    <div class="mc-etapes__fin">{{ $actions }}</div>
                @endisset
            </div>
        @elseif (isset($actions))
            <div class="mc-form__actions">
                {{ $actions }}
            </div>
        @endif
    </form>
</section>

@if ($etapes)
    <script>
        // Navigation entre les étapes du formulaire (onglets + Précédent / Suivant).
        (() => {
            const ecran = document.getElementById(@json($idEcran));
            const form = ecran.querySelector('form');
            const etapes = [...ecran.querySelectorAll('.mc-etape')];
            const onglets = [...ecran.querySelectorAll('.mc-onglet[data-cible]')];
            const precedent = ecran.querySelector('[data-mc-precedent]');
            const suivant = ecran.querySelector('[data-mc-suivant]');
            const annuler = ecran.querySelector('[data-mc-annuler]');
            const fin = ecran.querySelector('.mc-etapes__fin');
            let courante = 0;

            function afficher(i) {
                courante = i;
                const derniere = i === etapes.length - 1;
                etapes.forEach((etape, j) => etape.hidden = j !== i);
                onglets.forEach((onglet, j) => {
                    onglet.classList.toggle('mc-onglet--actif', j === i);
                    onglet.setAttribute('aria-selected', j === i);
                });
                if (annuler) annuler.hidden = i !== 0;   // "Annuler" à la 1re étape…
                precedent.hidden = i === 0;              // …"Précédent" ensuite
                suivant.hidden = derniere;               // "Suivant" partout sauf à la fin
                if (fin) fin.hidden = !derniere;
                window.scrollTo({ top: 0 });
            }

            onglets.forEach((onglet, j) => onglet.addEventListener('click', () => afficher(j)));
            precedent.addEventListener('click', () => afficher(courante - 1));
            suivant.addEventListener('click', () => afficher(courante + 1));

            // Champ obligatoire vide dans une étape cachée : on ouvre cette étape
            // pour que le navigateur puisse montrer l'erreur.
            let dejaOuvert = false;
            form.addEventListener('invalid', (e) => {
                if (dejaOuvert) return;
                const k = etapes.findIndex((etape) => etape.contains(e.target));
                if (k >= 0 && k !== courante) afficher(k);
                dejaOuvert = true;
                setTimeout(() => dejaOuvert = false);
            }, true);

            // Retour du serveur avec des erreurs : on ouvre la première étape concernée.
            const avecErreur = etapes.findIndex((etape) => etape.querySelector('.mc-champ__erreur'));
            ecran.classList.add('mc-ecran--js');
            afficher(avecErreur >= 0 ? avecErreur : 0);
        })();
    </script>
@endif
