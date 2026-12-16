@extends("layout.app")

@section("contenu")
    <article class="detail-oeuvre">

        @if (session('success'))
            <p class="message-succes">{{ session('success') }}</p>
        @endif

        <h1>{{ $oeuvre->nom }}</h1>

        <img class="detail-oeuvre__image"
             src="{{ \Illuminate\Support\Facades\Storage::url($oeuvre->media_url) }}"
             alt="{{ $oeuvre->nom }}">

        <dl class="detail-oeuvre__infos">
            <dt>Auteur</dt>
            <dd>{{ $oeuvre->auteur }}</dd>

            <dt>Thème</dt>
            <dd>{{ $oeuvre->theme ?? 'Non renseigné' }}</dd>

            <dt>Date de création</dt>
            <dd>{{ $oeuvre->date_creation->format('d/m/Y') }}</dd>

            <dt>Salle</dt>
            <dd>{{ $oeuvre->salle?->nom ?? 'Non exposée' }}</dd>
        </dl>

        <h2>Information</h2>
        {{-- e() échappe le HTML (sécurité), PUIS nl2br() transforme les retours à la ligne en <br> --}}
        <p>{!! nl2br(e($oeuvre->description)) !!}</p>

        <h2>Tags</h2>
        @forelse ($oeuvre->tags as $tag)
            <span class="tag">{{ $tag->intitule }}</span>
        @empty
            <p>Aucun tag.</p>
        @endforelse

            <h2 id="avis">Avis</h2>
            @auth
                <form action="{{ route('oeuvres.avis', $oeuvre) }}" method="POST" class="avis">
                    @csrf
                    {{-- Deux boutons submit avec le même name : seul celui qui est cliqué envoie sa value --}}
                    <button type="submit" name="avis" value="like"
                            class="avis__bouton {{ $monAvis === true ? 'avis__bouton--actif' : '' }}"
                            aria-pressed="{{ $monAvis === true ? 'true' : 'false' }}">
                        👍 {{ $oeuvre->nb_likes }}
                    </button>
                    <button type="submit" name="avis" value="dislike"
                            class="avis__bouton {{ $monAvis === false ? 'avis__bouton--actif' : '' }}"
                            aria-pressed="{{ $monAvis === false ? 'true' : 'false' }}">
                        👎 {{ $oeuvre->nb_dislikes }}
                    </button>
                </form>
                @if ($monAvis !== null)
                    <p class="avis__aide">Recliquez sur votre choix pour annuler votre avis.</p>
                @endif
            @else
                <p>👍 {{ $oeuvre->nb_likes }} — 👎 {{ $oeuvre->nb_dislikes }}</p>
                <p><a href="{{ route('login') }}">Connectez-vous</a> pour donner votre avis.</p>
            @endauth

        <h2>Commentaires ({{ $oeuvre->commentaires->count() }})</h2>
        @forelse ($oeuvre->commentaires as $commentaire)
            <div class="commentaire">
                <h3>{{ $commentaire->titre }}</h3>
                <p class="commentaire__meta">
                    Par {{ $commentaire->user->name }}, le {{ $commentaire->created_at->format('d/m/Y') }}
                    @if ($commentaire->note !== null)
                        — {{ $commentaire->note }}/5
                    @endif
                </p>
                {{-- Affiché en texte échappé pour l'instant : voir le ticket "Commenter" --}}
                <p>{{ $commentaire->contenu }}</p>
            </div>
        @empty
            <p>Aucun commentaire pour le moment.</p>
        @endforelse

        <p>
            <a href="{{ route('oeuvres.index') }}">← Toutes les œuvres</a>
        </p>
            @can('update', $oeuvre)
                <p><a href="{{ route('oeuvres.edit', $oeuvre) }}">Modifier l'œuvre</a></p>
            @endcan

        @include('oeuvres.bouton-supprimer', ['oeuvre' => $oeuvre])
    </article>
@endsection