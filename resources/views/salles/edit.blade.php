@extends("layout.app")

@section("contenu")
    @php
        // Après une erreur de validation on reprend la saisie, sinon l'état en base.
        // (old('suivantes', défaut) renverrait le défaut si tout était décoché.)
        $saisieEnCours   = session()->hasOldInput();
        $suivantesCochees = $saisieEnCours ? old('suivantes', []) : $salle->suivantes->pluck('id')->all();
    @endphp

    {{-- "files" pour le plan ; method="PUT" est simulé avec @method par le composant --}}
    <x-mc.form :action="route('salles.update', $salle)" method="PUT" files :titre="'Modifier la salle « ' . $salle->nom . ' »'">
        <x-mc.input name="nom" label="Nom" :value="$salle->nom" maxlength="100" required />

        <x-mc.input name="theme" label="Thème" :value="$salle->theme" maxlength="50" required />

        <x-mc.select name="dimension" label="Décor (dimension)" placeholder="Aucun (affichage classique)"
                     :options="App\Models\Salle::DIMENSIONS" :value="$salle->dimension" />

        <x-mc.textarea name="description" label="Description" :value="$salle->description" rows="5" required />

        <x-mc.fichier name="plan" label="Remplacer le plan (facultatif)" accept="image/*" :apercu="$salle->planUrl()" />

        <x-mc.groupe titre="Salles suivantes dans le parcours" :erreurs="['suivantes', 'suivantes.*']">
            @if ($salles->isEmpty())
                <p class="mc-champ__aide">Aucune autre salle n'existe pour l'instant.</p>
            @else
                <div class="mc-cases">
                    @foreach ($salles as $autre)
                        <x-mc.checkbox name="suivantes[]" :value="$autre->id" :label="$autre->nom"
                                       :checked="in_array($autre->id, $suivantesCochees)" />
                    @endforeach
                </div>
            @endif
        </x-mc.groupe>

        <x-mc.groupe titre="Œuvres exposées dans cette salle" :erreurs="['oeuvres']"
                     aide="Décochez une œuvre pour la retirer de la salle (elle redeviendra disponible). Pour chaque œuvre cochée, indiquez sa position en pixels sur le plan.">
            @forelse ($oeuvresDisponibles as $oeuvre)
                @php
                    $dansCetteSalle = $oeuvre->salle_id === $salle->id;
                    $cochee = $saisieEnCours
                        ? (bool) old("oeuvres.{$oeuvre->id}.ajouter")
                        : $dansCetteSalle;
                @endphp

                <div class="mc-ligne-oeuvre">
                    <x-mc.checkbox name="oeuvres[{{ $oeuvre->id }}][ajouter]" value="1" :checked="$cochee">
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($oeuvre->thumbnail_url) }}" alt="" width="50" class="mc-case__miniature">
                        {{ $oeuvre->nom }}
                        @if ($dansCetteSalle) <em>(dans cette salle)</em> @endif
                    </x-mc.checkbox>

                    <x-mc.input type="number" min="0" court label="X"
                                name="oeuvres[{{ $oeuvre->id }}][coord_x]" :value="$oeuvre->coord_x" />
                    <x-mc.input type="number" min="0" court label="Y"
                                name="oeuvres[{{ $oeuvre->id }}][coord_y]" :value="$oeuvre->coord_y" />
                </div>
            @empty
                <p class="mc-champ__aide">Aucune œuvre disponible.</p>
            @endforelse
        </x-mc.groupe>

        <x-slot:actions>
            <x-mc.bouton :href="route('salles.show', $salle)">Annuler</x-mc.bouton>
            <x-mc.bouton type="submit">Enregistrer les modifications</x-mc.bouton>
        </x-slot:actions>
    </x-mc.form>
@endsection
