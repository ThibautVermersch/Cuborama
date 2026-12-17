@extends('layout.app', ['title' => 'Mon profil'])

@section('contenu')
    {{-- mc-accueil : même police + fond terre sous le footer que la page d'accueil --}}
    <div class="mc-accueil mc-profil">
        {{-- Ciel : avatar, nom et statistiques façon inventaire --}}
        <section class="mc-ciel">
            <x-nuages/>

            <div class="mc-hero">
                <img src="{{ $user->avatarUrl() }}" alt="Avatar de {{ $user->name }}" class="mc-profil__avatar">

                <h1 class="mc-profil__nom">{{ $user->name }}</h1>

                <p class="mc-panneau mc-profil__role">{{ ucfirst(strtolower($user->role->value)) }}</p>

                <p class="mc-accroche">{{ $user->email }}</p>

                <ul class="mc-inventaire">
                    <li class="mc-slot">
                        <strong>{{ $oeuvresAimees->count() }}</strong>
                        <span>aimée(s)</span>
                    </li>
                    <li class="mc-slot">
                        <strong>{{ $commentaires->count() }}</strong>
                        <span>avis</span>
                    </li>
                    @if ($user->isCommissaire())
                        <li class="mc-slot">
                            <strong>{{ $salles->count() }}</strong>
                            <span>salle(s)</span>
                        </li>
                    @endif
                </ul>

                <a href="{{ route('profil.edit') }}" class="mc-bouton">Modifier mon profil</a>
            </div>
        </section>

        {{-- Sol : bande d'herbe puis la terre qui accueille le contenu --}}
        <div class="mc-herbe" aria-hidden="true"></div>

        <div class="mc-terre">
            {{-- Salles du commissaire --}}
            @if ($user->isCommissaire())
                <section class="mc-profil__section">
                    <h2 class="mc-sous-titre">Mes salles ({{ $salles->count() }})</h2>

                    @if ($salles->isEmpty())
                        <p class="mc-profil__vide">Vous n'avez la charge d'aucune salle.</p>
                    @else
                        <ul class="mc-profil__salles">
                            @foreach ($salles as $salle)
                                <li class="mc-bloc mc-profil__salle">
                                    <span class="mc-cube mc-cube--pierre" aria-hidden="true"></span>
                                    <div>
                                        <h3>{{ $salle->nom }}</h3>
                                        <p>{{ $salle->theme }} · {{ $salle->oeuvres_count }} œuvre(s)</p>
                                    </div>
                                    {{-- TODO : remplacer par la route de gestion des salles quand elle existera --}}
                                    <a href="{{ Route::has('salles.edit') ? route('salles.edit', $salle) : '#' }}" class="mc-bouton mc-profil__bouton-sm">Gérer</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @endif

            {{-- Œuvres aimées --}}
            <section class="mc-profil__section">
                <h2 class="mc-sous-titre">Œuvres que j'aime ({{ $oeuvresAimees->count() }})</h2>

                @if ($oeuvresAimees->isEmpty())
                    <p class="mc-profil__vide">Vous n'avez encore aimé aucune œuvre.</p>
                @else
                    <ul class="mc-profil__oeuvres">
                        @foreach ($oeuvresAimees as $oeuvre)
                            @include('profil._oeuvre', ['oeuvre' => $oeuvre])
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Œuvres pas aimées --}}
            <section class="mc-profil__section">
                <h2 class="mc-sous-titre">Œuvres que je n'ai pas aimées ({{ $oeuvresPasAimees->count() }})</h2>

                @if ($oeuvresPasAimees->isEmpty())
                    <p class="mc-profil__vide">Vous avez aimé toutes les œuvres !</p>
                @else
                    <ul class="mc-profil__oeuvres">
                        @foreach ($oeuvresPasAimees as $oeuvre)
                            @include('profil._oeuvre', ['oeuvre' => $oeuvre])
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Commentaires --}}
            <section class="mc-profil__section">
                <h2 class="mc-sous-titre">Mes commentaires ({{ $commentaires->count() }})</h2>

                @if ($commentaires->isEmpty())
                    <p class="mc-profil__vide">Vous n'avez posté aucun commentaire.</p>
                @else
                    <ul class="mc-profil__commentaires">
                        @foreach ($commentaires as $commentaire)
                            <li class="mc-bloc">
                                <p class="mc-profil__meta">
                                    Sur <strong>{{ $commentaire->oeuvre->nom }}</strong>
                                    · {{ $commentaire->created_at?->format('d/m/Y') }}
                                </p>
                                <h3>{{ $commentaire->titre }}</h3>
                                <p>{{ $commentaire->contenu }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
@endsection
