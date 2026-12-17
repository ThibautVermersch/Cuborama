@extends('layout.app')

@section('contenu')
    <div class="mc-accueil">
        {{-- Ciel : logo, accroche, portail de visite et arbres --}}
        <section class="mc-ciel">
            {{-- Soleil en haut à gauche, derrière les nuages --}}
            <img src="{{ Vite::asset('resources/images/accueil/soleil.png') }}" alt="" class="mc-soleil" aria-hidden="true">

            <x-nuages/>

            <div class="mc-hero">
                @if (session('erreur'))
                    <p class="alert alert-erreur" role="alert">{{ session('erreur') }}</p>
                @endif

                <img src="{{ Vite::asset('resources/images/CuboramaPixel.svg') }}" alt="" class="mc-hero__logo">

                <h1 class="mc-titre">
                    <span class="mc-titre--terre">CUB</span><span class="mc-titre--herbe">OR</span><span class="mc-titre--ombre">AMA</span>
                </h1>

                <p class="mc-accroche">
                    Une galerie à explorer bloc par bloc, en deux salles :
                    des paysages à couper le souffle et des constructions démesurées.
                </p>
            </div>

            {{-- Le portail : cliquer dessus lance l'animation puis démarre la visite --}}
            <div class="mc-portail-zone">
                @if ($visiteOuverte)
                    <p class="mc-portail-message">Cliquez sur le portail pour commencer la visite</p>
                    <span class="mc-portail-fleche" aria-hidden="true">▼</span>
                    <a href="{{ route('visite.demarrer') }}" class="mc-portail" id="portail-visite">
                        <img src="{{ Vite::asset('resources/images/accueil/aether.webp') }}" alt="Entrer dans le portail et commencer la visite">
                    </a>
                @else
                    <p class="mc-portail-message">La visite ouvrira bientôt</p>
                    <span class="mc-portail mc-portail--eteint">
                        <img src="{{ Vite::asset('resources/images/accueil/aether.webp') }}" alt="Portail encore fermé">
                    </span>
                @endif
            </div>

            {{-- Petite forêt de part et d'autre du portail (images animées de resources/images/accueil/arbre/) --}}
            @foreach (['sapin', 'chene', 'bouleau', 'erable', 'cerisier', 'pommier'] as $arbre)
                <img src="{{ Vite::asset("resources/images/accueil/arbre/$arbre.webp") }}" alt=""
                     class="mc-arbre mc-arbre--{{ $arbre }}" aria-hidden="true">
            @endforeach

            {{-- Une abeille traverse le ciel --}}
            <span class="mc-abeille" aria-hidden="true">
                <img src="{{ Vite::asset('resources/images/accueil/arbre/abeille.webp') }}" alt="">
            </span>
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

    {{-- Voile bleu qui envahit l'écran quand on entre dans le portail --}}
    <div class="mc-transition" aria-hidden="true"></div>

    <script>
        (() => {
            const portail = document.getElementById('portail-visite');
            if (!portail) return;

            portail.addEventListener('click', (e) => {
                // Sans animation si l'utilisateur la désactive, ou si ctrl/cmd-clic (nouvel onglet)
                if (e.ctrlKey || e.metaKey || e.shiftKey
                    || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

                e.preventDefault();
                document.body.classList.add('mc-entree');
                setTimeout(() => { window.location.href = portail.href; }, 1400);
            });

            // Retour arrière (cache du navigateur) : on remet la page dans son état normal
            window.addEventListener('pageshow', () => document.body.classList.remove('mc-entree'));
        })();
    </script>
@endsection
