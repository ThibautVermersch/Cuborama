@extends("layout.app")

@section("contenu")
    {{-- mc-accueil : même ambiance que l'accueil (ciel, herbe, terre) --}}
    <div class="mc-accueil mc-galerie">
        {{-- Ciel : titre et nombre d'œuvres --}}
        <section class="mc-ciel">
            <x-nuages/>

            <div class="mc-hero">
                {{-- "OE" en deux lettres : la police Boston Caps n'a pas le caractère "Œ" --}}
                <h1 class="mc-titre" aria-label="Œuvres">
                    <span class="mc-titre--terre">OEU</span><span class="mc-titre--herbe">VR</span><span class="mc-titre--ombre">ES</span>
                </h1>

                <p class="mc-accroche">Toutes les œuvres de la galerie, accrochées comme des tableaux.</p>

                <p class="mc-panneau">{{ $oeuvres->count() }} œuvre(s)</p>

                @can('create', App\Models\Oeuvre::class)
                    <a href="{{ route('oeuvres.create') }}" class="mc-bouton">Créer une œuvre</a>
                @endcan
            </div>
        </section>

        {{-- Sol : bande d'herbe puis la terre où sont accrochés les tableaux --}}
        <div class="mc-herbe" aria-hidden="true"></div>

        <section class="mc-terre">
            @if (session('success'))
                <p class="mc-form__message mc-galerie__message" role="status">{{ session('success') }}</p>
            @endif

            @if ($oeuvres->isEmpty())
                <p class="mc-profil__vide">Aucune œuvre pour le moment.</p>
            @else
                <ul class="mc-galerie__grille">
                    @foreach ($oeuvres as $oeuvre)
                        <li class="mc-galerie__oeuvre">
                            <a href="{{ route('oeuvres.show', $oeuvre) }}" class="mc-profil__lien-oeuvre">
                                <figure class="mc-tableau">
                                    <div class="mc-tableau__cadre">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($oeuvre->thumbnail_url) }}"
                                             alt="{{ $oeuvre->nom }}" loading="lazy">
                                    </div>
                                    <figcaption class="mc-tableau__nom">
                                        {{ $oeuvre->nom }}
                                        <span class="mc-galerie__auteur">{{ $oeuvre->auteur }}</span>
                                        {{-- ?-> : si salle est null, on n'essaie pas de lire ->nom (pas d'erreur) --}}
                                        <span @class(['mc-galerie__salle', 'mc-galerie__salle--non' => ! $oeuvre->salle])>
                                            {{ $oeuvre->salle?->nom ?? 'Non exposée' }}
                                        </span>
                                    </figcaption>
                                </figure>
                            </a>

                            @include('oeuvres.bouton-supprimer', ['oeuvre' => $oeuvre])
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
