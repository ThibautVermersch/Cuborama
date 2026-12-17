@extends("layout.app")

@section("contenu")
    {{-- "files" pour les images ; method="PUT" est simulé avec @method par le composant --}}
    <x-mc.form :action="route('oeuvres.update', $oeuvre)" method="PUT" files :titre="'Modifier « ' . $oeuvre->nom . ' »'">
        {{-- Les composants affichent old('nom') après une erreur, SINON la valeur actuelle --}}
        <x-mc.input name="nom" label="Nom" :value="$oeuvre->nom" maxlength="100" required />

        <x-mc.input name="theme" label="Thème" :value="$oeuvre->theme" maxlength="50" required />

        <x-mc.input name="auteur" label="Auteur" :value="$oeuvre->auteur" maxlength="100" required />

        <x-mc.textarea name="description" label="Information" :value="$oeuvre->description" rows="5" required />

        {{-- Un champ type="date" attend le format AAAA-MM-JJ --}}
        <x-mc.input type="date" name="date_creation" label="Date de création de l'œuvre"
                    :value="$oeuvre->date_creation?->format('Y-m-d')" />

        <x-mc.fichier name="media" label="Nouvelle image (laisser vide pour garder l'actuelle)" accept="image/*"
                      :apercu="\Illuminate\Support\Facades\Storage::url($oeuvre->media_url)" />

        <x-mc.fichier name="thumbnail" label="Nouvelle miniature (laisser vide pour garder l'actuelle)" accept="image/*"
                      :apercu="\Illuminate\Support\Facades\Storage::url($oeuvre->thumbnail_url)" />

        @include('oeuvres.champ-tags', ['tagsCoches' => $oeuvre->tags->pluck('id')->all()])

        <x-slot:actions>
            <x-mc.bouton :href="route('oeuvres.show', $oeuvre)">Annuler</x-mc.bouton>
            <x-mc.bouton type="submit">Enregistrer les modifications</x-mc.bouton>
        </x-slot:actions>
    </x-mc.form>
@endsection
