@extends("layout.app")

@section("contenu")
    @php
        $nomGroupe = "Groupe 16 : LaiKip";

        $membres = [
            ['prenom' => 'Thomas', 'nom' => 'Barloy'],
            ['prenom' => 'Maxence', 'nom' => 'Beauvais'],
            ['prenom' => 'Thibaut', 'nom' => 'Vermersch'],
            ['prenom' => 'Lohan', 'nom' => 'De Gorter'],
            ['prenom' => 'Florian', 'nom' => 'Valembois'],
            ['prenom' => 'Noémie', 'nom' => 'Riviere'],
        ];
        // Les 3 textures de cube de l'accueil, utilisées à tour de rôle
        $cubes = ['herbe', 'bois', 'pierre'];
    @endphp

    {{-- mc-accueil : même police + fond terre sous le footer que la page d'accueil --}}
    <div class="mc-accueil">
        {{-- Ciel : titre et nom du groupe --}}
        <section class="mc-ciel">
            <span class="mc-nuage mc-nuage--1" aria-hidden="true"></span>
            <span class="mc-nuage mc-nuage--2" aria-hidden="true"></span>
            <span class="mc-nuage mc-nuage--3" aria-hidden="true"></span>

            <div class="mc-hero">
                <img src="{{ Vite::asset('resources/images/CuboramaPixel.svg') }}" alt="" class="mc-hero__logo">

                <h1 class="mc-titre">
                    <span class="mc-titre--terre">CON</span><span class="mc-titre--herbe">TA</span><span class="mc-titre--terre">CT</span>
                </h1>

                <p class="mc-accroche">L'équipe qui a construit la galerie, bloc par bloc.</p>

                {{-- Nom du groupe sur un panneau en bois --}}
                <p class="mc-panneau">{{ $nomGroupe }}</p>
            </div>
        </section>

        {{-- Sol : bande d'herbe puis la terre qui accueille les membres --}}
        <div class="mc-herbe" aria-hidden="true"></div>

        <section class="mc-terre">
            <h2 class="mc-sous-titre">Les membres</h2>

            <ul class="mc-membres">
                @foreach ($membres as $membre)
                    <li class="mc-bloc mc-bloc--centre">
                        {{-- $loop->index vaut 0, 1, 2, 3... ; % 3 donne 0, 1, 2, 0, 1, 2 --}}
                        <span class="mc-cube mc-cube--{{ $cubes[$loop->index % 3] }}" aria-hidden="true"></span>
                        <h3>{{ $membre['prenom'] }}</h3>
                        <p class="mc-membre__nom">{{ $membre['nom'] }}</p>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection