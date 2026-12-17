{{--
    Salle de la dimension Aether (incluse par salles/show.blade.php quand $salle->dimension === 'aether').
    Le ciel de l'Aether est son décor, avec des îles flottantes tirées au hasard.
    Tout en bas, un portail par salle suivante du parcours, posé sur une île ; l'image du portail
    dépend de la dimension de la salle visée.
    Si c'est la salle d'entrée, un texte de bienvenue explique la visite.
    Les outils de gestion (réservés à ceux qui en ont le droit) reprennent les composants x-mc.*
    des formulaires.
--}}
<section class="aether">
    <x-nuages/>
    <x-aether.iles :nombre="6" :exclure="['05-Jumelles.svg']"/>

    <h1 class="visually-hidden">{{ $salle->nom }}</h1>

    {{-- Accueil des visiteurs (seulement dans la salle d'entrée) : le concept et comment avancer --}}
    @if ($salle->entree)
    <div class="aether-bienvenue">
        <h2 class="aether-bienvenue__titre">Bienvenue dans <span class="marque">Cuborama</span> !</h2>
        <p>
            Vous flottez dans l'Aether, le point de départ de la visite.
            Cuborama est une galerie d'art en blocs : chaque salle est un monde à part,
            rempli de paysages et de constructions imaginés par la communauté.
        </p>
        <ul class="aether-bienvenue__etapes">
            <li><span class="aether-bienvenue__puce" aria-hidden="true"></span>Traversez le portail en bas de la page pour entrer dans la première salle.</li>
            <li><span class="aether-bienvenue__puce" aria-hidden="true"></span>Dans chaque salle, cliquez sur une œuvre pour la découvrir en détail.</li>
            <li><span class="aether-bienvenue__puce" aria-hidden="true"></span>Chaque salle mène à d'autres : choisissez votre chemin.</li>
            <li><span class="aether-bienvenue__puce" aria-hidden="true"></span>Connectez-vous pour aimer les œuvres, les commenter et proposer vos propres créations.</li>
        </ul>
    </div>
    @endif

    @include('salles.partials.gestion')

    @include('salles.partials.sorties', ['ileSocle' => 'resources/images/aether/iles/05-Jumelles.svg'])
</section>

@include('salles.partials.traversee')
