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

            {{-- Une abeille traverse le ciel : 5 points de vie, un clic = un dégât --}}
            <span class="mc-abeille" id="abeille-vol" aria-hidden="true">
                <span class="mc-abeille__corps" id="abeille">
                    <img src="{{ Vite::asset('resources/images/accueil/arbre/abeille.webp') }}" alt="">
                </span>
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

    {{-- Teinte rouge de dégât du jeu : 70 % de la couleur d'origine + 30 % de rouge pur --}}
    <svg width="0" height="0" style="position: absolute" aria-hidden="true" focusable="false">
        <filter id="filtre-degat" color-interpolation-filters="sRGB">
            <feColorMatrix type="matrix" values="0.7 0 0 0 0.3
                                                 0 0.7 0 0 0
                                                 0 0 0.7 0 0
                                                 0 0 0 1 0"/>
        </filter>
    </svg>

    {{-- Voile bleu qui envahit l'écran quand on entre dans le portail --}}
    <div class="mc-transition" aria-hidden="true"></div>

    <script>
        // L'abeille : 5 points de vie. Chaque clic = 1 dégât (teinte rouge + recul, avec une
        // demi-seconde d'invulnérabilité comme dans le jeu). À 0 PV elle tombe sur le côté,
        // disparaît dans un nuage de particules et lâche des orbes d'XP, puis réapparaît
        // 10 s après sa mort dans un nuage d'étincelles.
        (() => {
            const corps = document.getElementById('abeille');
            const vol = document.getElementById('abeille-vol');
            const ciel = corps?.closest('.mc-ciel');
            if (!corps || !vol || !ciel) return;

            const PV_MAX = 5;
            const DUREE_DEGAT = 500;      // temps d'invulnérabilité après un coup (ms)
            const DUREE_CHUTE = 1000;     // l'abeille tombe sur le côté avant de disparaître
            const DELAI_RETOUR = 10000;   // elle réapparaît 10 s après sa mort
            let pv = PV_MAX;
            let invulnerable = false;
            let morte = false;

            const pause = (etat) => {
                vol.style.animationPlayState = etat;
                corps.querySelector('img').style.animationPlayState = etat;
            };

            // Position du centre de l'abeille dans le ciel
            const centre = () => {
                const a = corps.getBoundingClientRect();
                const c = ciel.getBoundingClientRect();
                return { x: a.left - c.left + a.width / 2, y: a.top - c.top + a.height / 2, taille: a.width };
            };

            const element = (classe, x, y) => {
                const el = document.createElement('span');
                el.className = classe;
                el.setAttribute('aria-hidden', 'true');
                el.style.left = x + 'px';
                el.style.top = y + 'px';
                ciel.appendChild(el);
                return el;
            };

            // Nuage de fumée (petits carrés gris et blancs qui s'écartent en montant)
            const fumee = ({ x, y, taille }, couleurs = ['#ffffff', '#e6e6e6', '#c8c8c8', '#a9a9a9']) => {
                for (let i = 0; i < 18; i++) {
                    const p = element('mc-particule', x, y);
                    const cote = 6 + Math.random() * 10;
                    p.style.width = p.style.height = cote + 'px';
                    p.style.background = couleurs[i % couleurs.length];
                    const angle = Math.random() * Math.PI * 2;
                    const dist = taille * (0.3 + Math.random() * 0.6);
                    const dx = Math.cos(angle) * dist, dy = Math.sin(angle) * dist - 20;
                    p.animate([
                        { transform: 'translate(-50%, -50%) scale(1)', opacity: 1 },
                        { transform: `translate(calc(-50% + ${dx}px), calc(-50% + ${dy}px)) scale(0.4)`, opacity: 0 },
                    ], { duration: 600 + Math.random() * 500, easing: 'cubic-bezier(.2,.7,.4,1)', fill: 'forwards' })
                        .onfinish = () => p.remove();
                }
            };

            // Orbes d'XP : jaillissent, retombent sur un rebond, scintillent puis s'effacent
            const orbesXp = ({ x, y }) => {
                const nombre = 3 + Math.floor(Math.random() * 3);
                for (let i = 0; i < nombre; i++) {
                    const o = element('mc-orbe-xp', x, y);
                    const dx = (Math.random() - 0.5) * 140;
                    const haut = 40 + Math.random() * 40;
                    const bas = 70 + Math.random() * 50;
                    const t = (px, py) => `translate(calc(-50% + ${px}px), calc(-50% + ${py}px))`;
                    o.animate([
                        { transform: t(0, 0), offset: 0 },
                        { transform: t(dx * 0.4, -haut), offset: 0.3, easing: 'ease-in' },
                        { transform: t(dx * 0.8, bas), offset: 0.75, easing: 'ease-out' },
                        { transform: t(dx * 0.9, bas - 14), offset: 0.87, easing: 'ease-in' },
                        { transform: t(dx, bas), offset: 1 },
                    ], { duration: 1100, fill: 'forwards' });
                    o.animate([{ opacity: 1 }, { opacity: 1, offset: 0.85 }, { opacity: 0 }],
                        { duration: 4500, fill: 'forwards' }).onfinish = () => o.remove();
                }
            };

            // Réapparition : un petit nuage d'étincelles, puis l'abeille surgit en grossissant
            const reapparaitre = () => {
                pv = PV_MAX;
                morte = false;
                corps.classList.remove('mc-abeille__corps--morte', 'mc-abeille__corps--touchee');
                vol.classList.remove('mc-abeille--disparue');
                fumee(centre(), ['#fff6b0', '#ffe066', '#ffffff', '#f5c542']);
                corps.classList.add('mc-abeille__corps--apparition');
                corps.addEventListener('animationend', () => {
                    corps.classList.remove('mc-abeille__corps--apparition');
                    pause('running');
                }, { once: true });
            };

            const mourir = () => {
                morte = true;
                pause('paused');
                setTimeout(reapparaitre, DELAI_RETOUR);
                corps.classList.remove('mc-abeille__corps--touchee');
                corps.classList.add('mc-abeille__corps--morte');
                setTimeout(() => {
                    const pos = centre();
                    vol.classList.add('mc-abeille--disparue');
                    fumee(pos);
                    orbesXp(pos);
                }, DUREE_CHUTE);
            };

            corps.addEventListener('pointerdown', () => {
                if (morte || invulnerable) return;
                pv -= 1;
                if (pv <= 0) return mourir();

                invulnerable = true;
                corps.classList.remove('mc-abeille__corps--touchee');
                void corps.offsetWidth; // relance l'animation de recul
                corps.classList.add('mc-abeille__corps--touchee');
                setTimeout(() => {
                    invulnerable = false;
                    corps.classList.remove('mc-abeille__corps--touchee');
                }, DUREE_DEGAT);
            });
        })();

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
