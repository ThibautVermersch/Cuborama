@extends('layout.app', ['title' => 'Mon profil'])

@section('contenu')
    <div class="profil">
        {{-- En-tête --}}
        <section class="profil-header">
            <img src="{{ $user->avatarUrl() }}" alt="Avatar de {{ $user->name }}" class="avatar avatar-lg">
            <div>
                <h1>{{ $user->name }}</h1>
                <p>{{ $user->email }} · {{ ucfirst(strtolower($user->role->value)) }}</p>
                <a href="{{ route('profil.edit') }}" class="btn">Modifier mon profil</a>
            </div>
        </section>

        {{-- Salles du commissaire --}}
        @if ($user->isCommissaire())
            <section class="profil-section">
                <h2>Mes salles ({{ $salles->count() }})</h2>

                @if ($salles->isEmpty())
                    <p class="vide">Vous n'avez la charge d'aucune salle.</p>
                @else
                    <ul class="liste-salles">
                        @foreach ($salles as $salle)
                            <li>
                                <div>
                                    <strong>{{ $salle->nom }}</strong>
                                    <span>{{ $salle->theme }} · {{ $salle->oeuvres_count }} œuvre(s)</span>
                                </div>
                                {{-- TODO : remplacer par la route de gestion des salles quand elle existera --}}
                                <a href="{{ Route::has('salles.edit') ? route('salles.edit', $salle) : '#' }}" class="btn btn-sm">Gérer</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endif

        {{-- Œuvres aimées --}}
        <section class="profil-section">
            <h2>Œuvres que j'aime ({{ $oeuvresAimees->count() }})</h2>

            @if ($oeuvresAimees->isEmpty())
                <p class="vide">Vous n'avez encore aimé aucune œuvre.</p>
            @else
                <ul class="grille-oeuvres">
                    @foreach ($oeuvresAimees as $oeuvre)
                        @include('profil._oeuvre', ['oeuvre' => $oeuvre])
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Œuvres pas aimées --}}
        <section class="profil-section">
            <h2>Œuvres que je n'ai pas aimées ({{ $oeuvresPasAimees->count() }})</h2>

            @if ($oeuvresPasAimees->isEmpty())
                <p class="vide">Vous avez aimé toutes les œuvres !</p>
            @else
                <ul class="grille-oeuvres">
                    @foreach ($oeuvresPasAimees as $oeuvre)
                        @include('profil._oeuvre', ['oeuvre' => $oeuvre])
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Commentaires --}}
        <section class="profil-section">
            <h2>Mes commentaires ({{ $commentaires->count() }})</h2>

            @if ($commentaires->isEmpty())
                <p class="vide">Vous n'avez posté aucun commentaire.</p>
            @else
                <ul class="liste-commentaires">
                    @foreach ($commentaires as $commentaire)
                        <li>
                            <p class="commentaire-meta">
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
@endsection
