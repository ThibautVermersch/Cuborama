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

            <h2 id="exposition">Exposition</h2>

            @if ($oeuvre->salle !== null)
                {{-- ----- L'oeuvre est exposée ----- --}}
                <p>
                    Exposée dans la salle <strong>{{ $oeuvre->salle->nom }}</strong>
                    (position : {{ $oeuvre->coord_x }} % / {{ $oeuvre->coord_y }} %).
                </p>

                @can('retirer', $oeuvre)
                    <form action="{{ route('oeuvres.retirer', $oeuvre) }}" method="POST"
                          onsubmit="return confirm('Retirer cette œuvre de sa salle ? Elle ne sera plus visible dans la visite.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Retirer de la salle</button>
                    </form>
                @endcan
            @else
                {{-- ----- L'oeuvre n'est pas exposée ----- --}}
                <p>Cette œuvre n'est exposée dans aucune salle.</p>

                @if ($sallesPossibles->isNotEmpty())
                    <form action="{{ route('oeuvres.exposer', $oeuvre) }}" method="POST" class="form-exposer">
                        @csrf

                        <div>
                            <label for="salle_id">Salle</label>
                            <select id="salle_id" name="salle_id" required>
                                @foreach ($sallesPossibles as $salle)
                                    <option value="{{ $salle->id }}" @selected((string) old('salle_id') === (string) $salle->id)>
                                        {{ $salle->nom }}
                                    </option>
                                @endforeach
                            </select>
                            @error('salle_id') <p class="erreur">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="coord_x">Position horizontale (%)</label>
                            <input type="number" id="coord_x" name="coord_x" min="0" max="100" step="1"
                                   value="{{ old('coord_x', 50) }}" required>
                            @error('coord_x') <p class="erreur">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="coord_y">Position verticale (%)</label>
                            <input type="number" id="coord_y" name="coord_y" min="0" max="100" step="1"
                                   value="{{ old('coord_y', 50) }}" required>
                            @error('coord_y') <p class="erreur">{{ $message }}</p> @enderror
                        </div>

                        <p class="aide">0 % = bord gauche / haut, 50 % = centre, 100 % = bord droit / bas.</p>

                        <button type="submit">Exposer dans cette salle</button>
                    </form>
                @endif
            @endif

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
            <h2 id="commentaires">Commentaires ({{ $oeuvre->commentaires->count() }})</h2>

            {{-- ----- Formulaire pour commenter ----- --}}
            @auth
                @can('create', [App\Models\Commentaire::class, $oeuvre])
                    <form action="{{ route('commentaires.store', $oeuvre) }}" method="POST" class="form-commentaire">
                        @csrf

                        <div>
                            <label for="titre">Titre</label>
                            <input type="text" id="titre" name="titre" value="{{ old('titre') }}" maxlength="100" required>
                            @error('titre') <p class="erreur">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="note">Note</label>
                            <select id="note" name="note" required>
                                @for ($i = 5; $i >= 0; $i--)
                                    <option value="{{ $i }}" @selected((string) old('note', '5') === (string) $i)>
                                        {{ $i }}/5
                                    </option>
                                @endfor
                            </select>
                            @error('note') <p class="erreur">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="contenu">Commentaire</label>
                            <textarea id="contenu" name="contenu" rows="4" required>{{ old('contenu') }}</textarea>
                            <p class="aide">Balises autorisées : &lt;b&gt; &lt;i&gt; &lt;u&gt; &lt;p&gt; &lt;ul&gt; &lt;li&gt; &lt;br&gt;</p>
                            @error('contenu') <p class="erreur">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit">Publier</button>
                    </form>
                @else
                    <p class="aide">Vous avez déjà commenté cette œuvre. Vous pouvez modifier votre commentaire ci-dessous.</p>
                @endcan
            @else
                <p><a href="{{ route('login') }}">Connectez-vous</a> pour laisser un commentaire.</p>
            @endauth

            {{-- ----- Liste des commentaires ----- --}}
            @forelse ($oeuvre->commentaires as $commentaire)
                <div class="commentaire">
                    <h3>{{ $commentaire->titre }}</h3>
                    <p class="commentaire__meta">
                        Par {{ $commentaire->user->name }}, le {{ $commentaire->created_at->format('d/m/Y') }}
                        @if ($commentaire->note !== null)
                            — <span class="commentaire__note" title="{{ $commentaire->note }}/5">{{ str_repeat('★', $commentaire->note) }}{{ str_repeat('☆', 5 - $commentaire->note) }}</span>
                        @endif
                    </p>

                    {{-- {!! !!} : sans danger ici, car contenuSecurise() a déjà tout échappé --}}
                    <div class="commentaire__contenu">{!! $commentaire->contenuSecurise() !!}</div>

                    <div class="commentaire__actions">
                        @can('update', $commentaire)
                            <a href="{{ route('commentaires.edit', $commentaire) }}">Modifier</a>
                        @endcan
                        @can('delete', $commentaire)
                            <form action="{{ route('commentaires.destroy', $commentaire) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ce commentaire ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Supprimer</button>
                            </form>
                        @endcan
                    </div>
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