@extends("layout.app")

@section("contenu")
    <x-mc.form :action="route('tags.update', $tag)" method="PUT" :titre="'Modifier le tag « ' . $tag->intitule . ' »'">
        <x-mc.input name="intitule" label="Intitulé" :value="$tag->intitule" maxlength="20" required />

        <x-slot:actions>
            <x-mc.bouton :href="route('tags.index')">Annuler</x-mc.bouton>
            <x-mc.bouton type="submit">Enregistrer</x-mc.bouton>
        </x-slot:actions>
    </x-mc.form>
@endsection
