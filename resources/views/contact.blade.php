@extends("layout.app")

@section("contenu")
    @php
        $nomGroupe = "Groupe 16 : LaiKip";

        $membres = [
            ['prenom' => 'Thomas', 'nom' => 'Barloy', 'photo' => 'resources/images/photos/Thomas.jpg'],
            ['prenom' => 'Maxence', 'nom' => 'Beauvais', 'photo' => 'resources/images/photos/Maxence.jpg'],
            ['prenom' => 'Thibaut', 'nom' => 'Vermersch', 'photo' => 'resources/images/photos/Thibaut.jpg'],
            ['prenom' => 'Lohan', 'nom' => 'De Gorter', 'photo' => 'resources/images/photos/Lohan.jpg'],
            ['prenom' => 'Florian', 'nom' => 'Valembois', 'photo' => 'resources/images/photos/Florian.jpg'],
            ['prenom' => 'Noémie', 'nom' => 'Riviere', 'photo' => 'resources/images/photos/Noémie.jpg'],
        ];
        // Les 3 textures de cube de l'accueil, utilisées à tour de rôle
        $cubes = ['herbe', 'bois', 'pierre'];
    @endphp

    {{-- mc-accueil : même police + fond terre sous le footer que la page d'accueil --}}
    <div class="mc-accueil">
        {{-- Ciel : titre et nom du groupe --}}
        <section class="mc-ciel">
            <x-nuages/>

            <div class="mc-hero">
                <img src="{{ Vite::asset('resources/images/CuboramaPixel.svg') }}" alt="" class="mc-hero__logo">

                <h1 class="mc-titre">
                    <span class="mc-titre--terre">CON</span><span class="mc-titre--herbe">TA</span><span class="mc-titre--ombre">CT</span>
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
                        <div class="mc-tableau__cadre mc-membre__cadre">
                            <img
                                    src="{{ Vite::asset($membre['photo']) }}"
                                    alt="Photo de {{ $membre['prenom'] }} {{ $membre['nom'] }}"
                                    width="90"
                                    height="260"
                                    loading="lazy"
                            >
                        </div>
                        <h3>{{ $membre['prenom'] }}</h3>
                        <p class="mc-membre__nom">{{ $membre['nom'] }}</p>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection