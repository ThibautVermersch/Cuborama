@extends("layout.app")

@section("contenu")
    {{-- "files" ajoute enctype="multipart/form-data", OBLIGATOIRE pour envoyer des fichiers --}}
    <x-mc.form :action="route('oeuvres.store')" titre="Créer une œuvre" files :message="session('success')">
        <x-mc.input name="nom" label="Nom" maxlength="100" required />

        <x-mc.input name="theme" label="Thème" maxlength="50" required />

        <x-mc.input name="auteur" label="Auteur" maxlength="100" required />

        {{-- Le ticket l'appelle "information", la colonne s'appelle "description" --}}
        <x-mc.textarea name="description" label="Information" rows="5" required />

        <x-mc.input type="date" name="date_creation" label="Date de création de l'œuvre (facultatif)" />

        <x-mc.fichier name="media" label="Image" accept="image/*" required />

        <x-mc.fichier name="thumbnail" label="Miniature" accept="image/*" required />

        @include('oeuvres.champ-tags')

        <x-slot:actions>
            <x-mc.bouton type="submit" large>Créer l'œuvre</x-mc.bouton>
        </x-slot:actions>
    </x-mc.form>
@endsection
