@extends("layout.app")

@section("contenu")
    {{--
        Un seul formulaire découpé en 3 onglets (maquettes 03-1-creation, 03-2-plan, 03-3-oeuvres).
        "files" ajoute enctype="multipart/form-data", OBLIGATOIRE pour envoyer le plan.
    --}}
    <x-mc.form :action="route('salles.store')" files :message="session('success')"
               :annuler="url()->previous()"
               :etapes="['infos' => 'Créer une salle', 'plan' => 'Plan de la salle', 'oeuvres' => 'Œuvres à exposer dans la salle']">

        {{-- Onglet 1 : informations --}}
        <x-mc.etape id="infos">
            <x-mc.input name="nom" label="Nom" maxlength="100" required />

            <x-mc.input name="theme" label="Thème" maxlength="50" required />

            <x-mc.select name="dimension" label="Décor (dimension)" placeholder="Aucun (affichage classique)"
                         :options="App\Models\Salle::DIMENSIONS" />

            <x-mc.textarea name="description" label="Description" rows="6" required />
        </x-mc.etape>

        {{-- Onglet 2 : plan + salles suivantes --}}
        <x-mc.etape id="plan">
            <x-mc.fichier name="plan" label="Plan de la salle (image de fond)" accept="image/*" required />

            <x-mc.groupe titre="Salles suivantes dans le parcours (facultatif)" :erreurs="['suivantes', 'suivantes.*']">
                @if ($salles->isEmpty())
                    <p class="mc-champ__aide">Aucune autre salle n'existe pour l'instant.</p>
                @else
                    <div class="mc-cases">
                        @foreach ($salles as $autre)
                            <x-mc.checkbox name="suivantes[]" :value="$autre->id" :label="$autre->nom"
                                           :checked="in_array($autre->id, old('suivantes', []))" />
                        @endforeach
                    </div>
                @endif
            </x-mc.groupe>
        </x-mc.etape>

        {{-- Onglet 3 : œuvres à placer sur le plan --}}
        <x-mc.etape id="oeuvres">
            <x-mc.groupe titre="Œuvres à exposer dans cette salle (facultatif)" :erreurs="['oeuvres']"
                         aide="Seules les œuvres qui ne sont dans aucune salle sont proposées. Pour chaque œuvre cochée, indiquez sa position en pixels sur le plan.">
                @forelse ($oeuvresLibres as $oeuvre)
                    <div class="mc-ligne-oeuvre">
                        <x-mc.checkbox name="oeuvres[{{ $oeuvre->id }}][ajouter]" value="1"
                                       :checked="(bool) old('oeuvres.' . $oeuvre->id . '.ajouter')">
                            <img src="{{ \Illuminate\Support\Facades\Storage::url($oeuvre->thumbnail_url) }}" alt="" width="50" class="mc-case__miniature">
                            {{ $oeuvre->nom }}
                        </x-mc.checkbox>

                        <x-mc.input type="number" min="0" court label="X" name="oeuvres[{{ $oeuvre->id }}][coord_x]" />
                        <x-mc.input type="number" min="0" court label="Y" name="oeuvres[{{ $oeuvre->id }}][coord_y]" />
                    </div>
                @empty
                    <p class="mc-champ__aide">Aucune œuvre disponible : toutes sont déjà exposées dans une salle.</p>
                @endforelse
            </x-mc.groupe>
        </x-mc.etape>

        <x-slot:actions>
            <x-mc.bouton type="submit" class="mc-bouton-svg--large">Créer la salle</x-mc.bouton>
        </x-slot:actions>
    </x-mc.form>
@endsection
