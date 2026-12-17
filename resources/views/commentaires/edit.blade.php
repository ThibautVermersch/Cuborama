@extends("layout.app")

@section("contenu")
    @php
        // Notes de 5 à 0, affichées "5/5", "4/5"…
        $notes = [];
        for ($i = 5; $i >= 0; $i--) {
            $notes[$i] = "$i/5";
        }
    @endphp

    <x-mc.form :action="route('commentaires.update', $commentaire)" method="PUT" titre="Modifier le commentaire">
        <x-mc.input name="titre" label="Titre" :value="$commentaire->titre" maxlength="100" required />

        <x-mc.select name="note" label="Note" :options="$notes" :value="$commentaire->note ?? 5" required />

        <x-mc.textarea name="contenu" label="Commentaire" :value="$commentaire->contenu" rows="6" required
                       aide="Balises autorisées : <b> <i> <u> <p> <ul> <li> <br>" />

        <x-slot:actions>
            <x-mc.bouton :href="route('oeuvres.show', $commentaire->oeuvre_id) . '#commentaires'">Annuler</x-mc.bouton>
            <x-mc.bouton type="submit">Enregistrer</x-mc.bouton>
        </x-slot:actions>
    </x-mc.form>
@endsection
