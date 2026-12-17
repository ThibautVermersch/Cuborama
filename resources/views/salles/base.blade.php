{{--
    Salle sans dimension (incluse par salles/show.blade.php) : design de base au style Minecraft.
    Fond de terre assombri comme les écrans de formulaire, panneau de présentation,
    plan de la salle encadré avec ses œuvres, puis la même gestion et les mêmes portails
    que les salles à décor.
--}}
<section class="aether salle-base">
    {{-- Présentation de la salle --}}
    <div class="aether-bienvenue salle-titre">
        <p class="salle-titre__theme">{{ $salle->theme }}</p>
        <h1 class="aether-bienvenue__titre">{{ $salle->nom }}</h1>
        <p>{{ strip_tags($salle->description) }}</p>
        <p class="salle-titre__aide">Cliquez sur une œuvre du plan pour la découvrir.</p>
    </div>

    {{-- Plan de la salle : les œuvres placées dessus (coord_x / coord_y en %) --}}
    <div class="salle-base__plan">
        <h2 class="aether-gestion__titre">Plan de la salle</h2>
        @include('oeuvres.plan', ['salle' => $salle])
    </div>

    @include('salles.partials.gestion')

    @include('salles.partials.sorties', ['ileSocle' => 'resources/images/aether/iles-fixes/05-Jumelles.svg'])
</section>

@include('salles.partials.traversee')
