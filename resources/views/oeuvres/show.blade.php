@extends("layout.app")

@section("contenu")
    {{-- mc-accueil : même ambiance que l'accueil (ciel, herbe, terre) --}}
    <article class="mc-accueil mc-fiche">

        {{-- ===== Ciel : le tableau et son infobulle d'objet ===== --}}
        <section class="mc-ciel">
            <x-nuages/>

            <div class="mc-fiche__vitrine">
                <div class="mc-tableau mc-fiche__tableau">
                    <div class="mc-tableau__cadre">
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($oeuvre->media_url) }}" alt="{{ $oeuvre->nom }}">
                    </div>
                </div>

                {{-- Infobulle d'objet Minecraft : nom, puis les caractéristiques en couleurs --}}
                <div class="mc-infobulle">
                    @if (session('success'))
                        <p class="mc-infobulle__succes" role="status">{{ session('success') }}</p>
                    @endif

                    <h1 class="mc-infobulle__nom">{{ $oeuvre->nom }}</h1>
                    <p class="mc-infobulle__gris">Par {{ $oeuvre->auteur }}</p>

                    <dl class="mc-infobulle__infos">
                        <dt>Thème</dt>
                        <dd>{{ $oeuvre->theme ?? 'Non renseigné' }}</dd>

                        <dt>Création</dt>
                        <dd>{{ $oeuvre->date_creation?->format('d/m/Y') ?? 'Non renseignée' }}</dd>

                        <dt>Salle</dt>
                        <dd @class(['mc-infobulle__vert' => $oeuvre->salle, 'mc-infobulle__rouge' => ! $oeuvre->salle])>
                            {{ $oeuvre->salle?->nom ?? 'Non exposée' }}
                        </dd>
                    </dl>

                    {{-- Les tags s'affichent comme les enchantements d'un objet --}}
                    @if ($oeuvre->tags->isNotEmpty())
                        <ul class="mc-infobulle__tags" aria-label="Tags">
                            @foreach ($oeuvre->tags as $tag)
                                <li>{{ $tag->intitule }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mc-infobulle__gris">Aucun tag</p>
                    @endif

                    <p class="mc-infobulle__avis">👍 {{ $oeuvre->nb_likes }} &nbsp; 👎 {{ $oeuvre->nb_dislikes }}</p>
                </div>
            </div>

            {{-- Actions sur l'œuvre --}}
            <div class="mc-fiche__actions">
                <x-mc.bouton :href="route('oeuvres.index')">← Toutes les œuvres</x-mc.bouton>
                @can('update', $oeuvre)
                    <x-mc.bouton :href="route('oeuvres.edit', $oeuvre)">Modifier l'œuvre</x-mc.bouton>
                @endcan
                @include('oeuvres.bouton-supprimer', ['oeuvre' => $oeuvre])
            </div>
        </section>

        <div class="mc-herbe" aria-hidden="true"></div>

        {{-- ===== Terre : informations, exposition, avis, commentaires ===== --}}
        <div class="mc-terre mc-fiche__terre">

            {{-- ----- Information ----- --}}
            <section class="mc-fiche__section">
                <h2 class="mc-sous-titre">Information</h2>
                <div class="mc-bloc mc-fiche__texte">
                    {{-- e() échappe le HTML (sécurité), PUIS nl2br() transforme les retours à la ligne en <br> --}}
                    <p>{!! nl2br(e($oeuvre->description)) !!}</p>
                </div>
            </section>

            {{-- ----- Exposition ----- --}}
            <section class="mc-fiche__section" id="exposition">
                <h2 class="mc-sous-titre">Exposition</h2>

                @if ($oeuvre->salle !== null)
                    {{-- L'oeuvre est exposée --}}
                    <div class="mc-bloc">
                        <p>
                            Exposée dans la salle <strong>{{ $oeuvre->salle->nom }}</strong>
                            (position : {{ $oeuvre->coord_x }} % / {{ $oeuvre->coord_y }} %).
                        </p>

                        @can('retirer', $oeuvre)
                            <form action="{{ route('oeuvres.retirer', $oeuvre) }}" method="POST"
                                  onsubmit="return confirm('Retirer cette œuvre de sa salle ? Elle ne sera plus visible dans la visite.')">
                                @csrf
                                @method('DELETE')
                                <x-mc.bouton type="submit">Retirer de la salle</x-mc.bouton>
                            </form>
                        @endcan
                    </div>
                @else
                    {{-- L'oeuvre n'est pas exposée --}}
                    <p class="mc-profil__vide">Cette œuvre n'est exposée dans aucune salle.</p>

                    @if ($sallesPossibles->isNotEmpty())
                        <x-mc.form :action="route('oeuvres.exposer', $oeuvre)" class="mc-fiche__form">
                            <x-mc.select name="salle_id" label="Salle" :options="$sallesPossibles->pluck('nom', 'id')->all()" required />

                            <div class="mc-fiche__coordonnees">
                                <x-mc.input type="number" name="coord_x" label="Position horizontale (%)"
                                            :value="50" min="0" max="100" step="1" court required />
                                <x-mc.input type="number" name="coord_y" label="Position verticale (%)"
                                            :value="50" min="0" max="100" step="1" court required />
                            </div>
                            <p class="mc-champ__aide">0 % = bord gauche / haut, 50 % = centre, 100 % = bord droit / bas.</p>

                            <x-slot:actions>
                                <x-mc.bouton type="submit" large>Exposer dans cette salle</x-mc.bouton>
                            </x-slot:actions>
                        </x-mc.form>
                    @endif
                @endif
            </section>

            {{-- ----- Avis ----- --}}
            <section class="mc-fiche__section" id="avis">
                <h2 class="mc-sous-titre">Avis</h2>

                @auth
                    <form action="{{ route('oeuvres.avis', $oeuvre) }}" method="POST" class="mc-fiche__avis">
                        @csrf
                        {{-- Deux boutons submit avec le même name : seul celui qui est cliqué envoie sa value --}}
                        <button type="submit" name="avis" value="like"
                                @class(['mc-bouton-svg', 'mc-bouton-svg--enfonce' => $monAvis === true])
                                aria-pressed="{{ $monAvis === true ? 'true' : 'false' }}">
                            👍 {{ $oeuvre->nb_likes }}
                        </button>
                        <button type="submit" name="avis" value="dislike"
                                @class(['mc-bouton-svg', 'mc-bouton-svg--enfonce' => $monAvis === false])
                                aria-pressed="{{ $monAvis === false ? 'true' : 'false' }}">
                            👎 {{ $oeuvre->nb_dislikes }}
                        </button>
                    </form>
                    @if ($monAvis !== null)
                        <p class="mc-fiche__aide">Recliquez sur votre choix pour annuler votre avis.</p>
                    @endif
                @else
                    <p class="mc-profil__vide">
                        👍 {{ $oeuvre->nb_likes }} — 👎 {{ $oeuvre->nb_dislikes }} ·
                        <a href="{{ route('login') }}">Connectez-vous</a> pour donner votre avis.
                    </p>
                @endauth
            </section>

            {{-- ----- Commentaires ----- --}}
            <section class="mc-fiche__section" id="commentaires">
                <h2 class="mc-sous-titre">Commentaires ({{ $oeuvre->commentaires->count() }})</h2>

                {{-- Formulaire pour commenter --}}
                @auth
                    @can('create', [App\Models\Commentaire::class, $oeuvre])
                        @php
                            // Notes de 5 à 0, affichées "5/5", "4/5"…
                            $notes = [];
                            for ($i = 5; $i >= 0; $i--) {
                                $notes[$i] = "$i/5";
                            }
                        @endphp

                        <x-mc.form :action="route('commentaires.store', $oeuvre)" class="mc-fiche__form">
                            <x-mc.input name="titre" label="Titre" maxlength="100" required />

                            <x-mc.select name="note" label="Note" :options="$notes" :value="5" required />

                            <x-mc.textarea name="contenu" label="Commentaire" rows="4" required
                                           aide="Balises autorisées : <b> <i> <u> <p> <ul> <li> <br>" />

                            <x-slot:actions>
                                <x-mc.bouton type="submit" large>Publier</x-mc.bouton>
                            </x-slot:actions>
                        </x-mc.form>
                    @else
                        <p class="mc-fiche__aide">Vous avez déjà commenté cette œuvre. Vous pouvez modifier votre commentaire ci-dessous.</p>
                    @endcan
                @else
                    <p class="mc-profil__vide"><a href="{{ route('login') }}">Connectez-vous</a> pour laisser un commentaire.</p>
                @endauth

                {{-- Liste des commentaires --}}
                @if ($oeuvre->commentaires->isNotEmpty())
                    <ul class="mc-fiche__commentaires">
                        @foreach ($oeuvre->commentaires as $commentaire)
                            <li class="mc-bloc">
                                <p class="mc-profil__meta">
                                    Par <strong>{{ $commentaire->user->name }}</strong>, le {{ $commentaire->created_at->format('d/m/Y') }}
                                    @if ($commentaire->note !== null)
                                        — <span class="mc-fiche__note" title="{{ $commentaire->note }}/5">{{ str_repeat('★', $commentaire->note) }}{{ str_repeat('☆', 5 - $commentaire->note) }}</span>
                                    @endif
                                </p>
                                <h3>{{ $commentaire->titre }}</h3>

                                {{-- {!! !!} : sans danger ici, car contenuSecurise() a déjà tout échappé --}}
                                <div class="mc-fiche__contenu">{!! $commentaire->contenuSecurise() !!}</div>

                                @canany(['update', 'delete'], $commentaire)
                                    <div class="mc-fiche__commentaire-actions">
                                        @can('update', $commentaire)
                                            <x-mc.bouton :href="route('commentaires.edit', $commentaire)" class="mc-bouton-svg--petit">Modifier</x-mc.bouton>
                                        @endcan
                                        @can('delete', $commentaire)
                                            <form action="{{ route('commentaires.destroy', $commentaire) }}" method="POST"
                                                  onsubmit="return confirm('Supprimer ce commentaire ?')">
                                                @csrf
                                                @method('DELETE')
                                                <x-mc.bouton type="submit" class="mc-bouton-svg--petit">Supprimer</x-mc.bouton>
                                            </form>
                                        @endcan
                                    </div>
                                @endcanany
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="mc-profil__vide">Aucun commentaire pour le moment.</p>
                @endif
            </section>
        </div>
    </article>
@endsection
