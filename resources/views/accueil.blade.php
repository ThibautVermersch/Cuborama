@extends('layout.app')

@section('contenu')
    <div class="mc-accueil">
        {{-- Ciel : logo, accroche et bouton de visite --}}
        <section class="mc-ciel">
            <span class="mc-nuage mc-nuage--1" aria-hidden="true"></span>
            <span class="mc-nuage mc-nuage--2" aria-hidden="true"></span>
            <span class="mc-nuage mc-nuage--3" aria-hidden="true"></span>

            <div class="mc-hero">
                @if (session('erreur'))
                    <p class="alert alert-erreur" role="alert">{{ session('erreur') }}</p>
                @endif

                <img src="{{ Vite::asset('resources/images/CuboramaPixel.svg') }}" alt="" class="mc-hero__logo">

                <h1 class="mc-titre">
                    <span class="mc-titre--terre">CUB</span><span class="mc-titre--herbe">OR</span><span class="mc-titre--terre">AMA</span>
                </h1>

                <p class="mc-accroche">
                    Une galerie à explorer bloc par bloc, en deux salles :
                    des paysages à couper le souffle et des constructions démesurées.
                </p>

                @if ($visiteOuverte)
                    <a href="{{ route('visite.demarrer') }}" class="mc-bouton">Démarrer la visite</a>
                @else
                    <p class="mc-bouton mc-bouton--inactif">La visite ouvrira bientôt</p>
                @endif

                {{-- Les chiffres façon "inventaire" --}}
                <ul class="mc-inventaire" aria-label="La galerie en chiffres">
                    <li class="mc-slot">
                        <strong>{{ $nbSalles }}</strong>
                        <span>{{ Str::plural('salle', $nbSalles) }}</span>
                    </li>
                    <li class="mc-slot">
                        <strong>{{ $nbOeuvres }}</strong>
                        <span>{{ Str::plural('œuvre', $nbOeuvres) }}</span>
                    </li>
                </ul>
            </div>
        </section>

        {{-- Sol : bande d'herbe puis la terre qui accueille les étapes --}}
        <div class="mc-herbe" aria-hidden="true"></div>

        <section class="mc-terre">
            <h2 class="mc-sous-titre">Comment ça marche&nbsp;?</h2>

            <div class="mc-etapes">
                <article class="mc-bloc">
                    <span class="mc-cube mc-cube--herbe" aria-hidden="true"></span>
                    <h3>Parcourez les salles</h3>
                    <p>Commencez par la salle Paysages ou la salle Constructions, et passez de l'une à l'autre quand vous voulez.</p>
                </article>
                <article class="mc-bloc">
                    <span class="mc-cube mc-cube--bois" aria-hidden="true"></span>
                    <h3>Donnez votre avis</h3>
                    <p>Connectez-vous pour aimer les œuvres et laisser des commentaires.</p>
                </article>
                <article class="mc-bloc">
                    <span class="mc-cube mc-cube--pierre" aria-hidden="true"></span>
                    <h3>Exposez vos créations</h3>
                    <p>Connectez-vous pour proposer vos propres paysages et constructions à la galerie.</p>
                </article>
            </div>

            {{-- Exemples d'œuvres : images stockées dans resources/images/exemples/ --}}
            <h2 class="mc-sous-titre mc-sous-titre--exemples">Quelques exemples</h2>

            <div class="mc-exemples">
                @foreach ([
                    'paysages1.png' => 'Salle Paysages',
                    'paysages2.png' => 'Salle Paysages',
                    'construction1.png' => 'Salle Constructions',
                    'construction2.png' => 'Salle Constructions',
                ] as $fichier => $legende)
                    <figure class="mc-cadre">
                        <img src="{{ Vite::asset('resources/images/exemples/' . $fichier) }}" alt="Exemple de la {{ Str::lower($legende) }}" loading="lazy">
                        <figcaption>{{ $legende }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </section>
    </div>
@endsection
