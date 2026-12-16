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
    @endphp
    {{-- Police pixel (Google Fonts). Une balise <link rel="stylesheet"> est autorisée dans le body. --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap">

    <section class="contact">
        <h1 class="contact__titre">Contact</h1>

        {{-- Le nom du groupe sur un panneau en bois --}}
        <h2 class="contact__groupe">{{ $nomGroupe }}</h2>

        <ul class="contact__membres">
            @foreach ($membres as $membre)
                <li class="contact__membre">
                    {{-- Initiale du prénom dans un petit bloc de pierre --}}
                    <span class="contact__avatar" aria-hidden="true">
                        {{ mb_substr($membre['prenom'], 0, 1) }}
                    </span>
                    <span class="contact__prenom">{{ $membre['prenom'] }}</span>
                    <span class="contact__nom">{{ $membre['nom'] }}</span>
                </li>
            @endforeach
        </ul>
    </section>
@endsection