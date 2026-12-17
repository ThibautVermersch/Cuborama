{{--
    Gestion d'une salle à décor (Aether, Nether, End) : messages d'erreur, parcours,
    boutons de création / modification / entrée / suppression / verrou.
    Même style que les écrans de formulaire (composants x-mc.*).
    Usage : @include('salles.partials.gestion')   (variables : $salle, $sallesAjoutables)
--}}
@if (session('erreur') || session('error'))
    <p class="aether-alerte" role="alert">{{ session('erreur') ?? session('error') }}</p>
@endif

{{-- Gestion de la salle : même style que les écrans de formulaire --}}
@if (Gate::any(['gererParcours', 'update', 'verrouiller'], $salle) || Gate::allows('create', App\Models\Salle::class))
    <div class="aether-gestion">
        <h2 class="aether-gestion__titre">Gérer le parcours</h2>
        @if ($salle->entree)
            <p class="aether-gestion__statut">Cette salle est la salle d'entrée.</p>
        @endif

        @unless ($salle->editable)
            <p class="aether-gestion__verrou">Cette salle est verrouillée : sa modification est suspendue.</p>
        @endunless

        @can('gererParcours', $salle)
            <x-mc.groupe titre="Salles suivantes actuelles">
                @forelse ($salle->suivantes as $suivante)
                    <form action="{{ route('salles.suivantes.destroy', [$salle, $suivante]) }}" method="POST"
                          class="aether-gestion__ligne">
                        @csrf
                        @method('DELETE')
                        <span>{{ $suivante->nom }}</span>
                        <x-mc.bouton type="submit">Retirer</x-mc.bouton>
                    </form>
                @empty
                    <p class="mc-champ__aide">Aucune salle suivante : le portail ne mène nulle part.</p>
                @endforelse
            </x-mc.groupe>

            <x-mc.groupe titre="Ajouter une salle suivante">
                @if ($sallesAjoutables->isNotEmpty())
                    <form action="{{ route('salles.suivantes.store', $salle) }}" method="POST"
                          class="aether-gestion__ajout">
                        @csrf
                        <x-mc.select name="suivante_id" label="Salle" placeholder="— Choisir une salle —"
                                     :options="$sallesAjoutables->pluck('nom', 'id')->all()" required />
                        <x-mc.bouton type="submit">Ajouter</x-mc.bouton>
                    </form>
                @else
                    <p class="mc-champ__aide">Toutes les autres salles sont déjà dans le parcours.</p>
                @endif
            </x-mc.groupe>
        @endcan

        <div class="aether-gestion__actions">
            @can('create', App\Models\Salle::class)
                <x-mc.bouton :href="route('salles.create')">Créer une salle</x-mc.bouton>
            @endcan
            @can('update', $salle)
                <x-mc.bouton :href="route('salles.edit', $salle)">Modifier cette salle</x-mc.bouton>
            @endcan
            @can('update', $salle)
                @unless ($salle->entree)
                    <form action="{{ route('salles.definir-entree', $salle) }}" method="POST"
                          onsubmit="return confirm('Définir cette salle comme salle d\'entrée ? L\'entrée actuelle sera désactivée.');">
                        @csrf
                        @method('PATCH')
                        <x-mc.bouton type="submit" large>Définir comme salle d'entrée</x-mc.bouton>
                    </form>
                @endunless
            @endcan
            @can('delete', $salle)
                @unless ($salle->entree)
                    <form action="{{ route('salles.destroy', $salle) }}" method="POST"
                          onsubmit="return confirm('Supprimer définitivement cette salle ? Ses œuvres ne seront pas supprimées.');">
                        @csrf
                        @method('DELETE')
                        <x-mc.bouton type="submit" large>Supprimer cette salle</x-mc.bouton>
                    </form>
                @endunless
            @endcan
            @can('verrouiller', $salle)
                <form action="{{ route('salles.verrou', $salle) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <x-mc.bouton type="submit" large>
                        {{ $salle->editable ? 'Verrouiller la salle' : 'Déverrouiller la salle' }}
                    </x-mc.bouton>
                </form>
            @endcan
        </div>
    </div>
@endif
