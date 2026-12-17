@extends('layout.app', ['title' => 'Modifier mon profil'])

@section('contenu')
    @php
        // Deux onglets = deux formulaires Fortify séparés : on n'affiche que celui de l'onglet choisi.
        // Après une erreur ou un succès sur le mot de passe, on revient directement sur son onglet.
        $surMotDePasse = request('onglet') === 'mot-de-passe'
            || $errors->getBag('updatePassword')->isNotEmpty()
            || session('status') === 'password-updated';

        $onglets = [
            'Mes informations' => route('profil.edit'),
            'Mot de passe' => route('profil.edit', ['onglet' => 'mot-de-passe']),
        ];
    @endphp

    @if (! $surMotDePasse)
        {{-- Onglet 1 : informations du profil (nom, email, avatar) : route Fortify --}}
        <x-mc.form :action="route('user-profile-information.update')" method="PUT" files
                   :message="session('status') === 'profile-information-updated' ? 'Votre profil a été mis à jour.' : null">
            <x-slot:onglets>
                <x-mc.onglets :onglets="$onglets" actif="Mes informations" />
            </x-slot:onglets>

            <x-mc.fichier name="avatar" label="Changer d'avatar" accept="image/*" :apercu="$user->avatarUrl()"
                          aide="JPG, PNG, GIF ou WebP, 2 Mo maximum." bag="updateProfileInformation" />

            <x-mc.input name="name" label="Nom" :value="$user->name"
                        bag="updateProfileInformation" required autocomplete="name" />

            <x-mc.input name="email" type="email" label="Adresse email" :value="$user->email"
                        bag="updateProfileInformation" required autocomplete="email" />

            <x-slot:actions>
                <x-mc.bouton :href="route('profil.show')">Retour à mon profil</x-mc.bouton>
                <x-mc.bouton type="submit">Enregistrer</x-mc.bouton>
            </x-slot:actions>
        </x-mc.form>
    @else
        {{-- Onglet 2 : mot de passe : route Fortify --}}
        <x-mc.form :action="route('user-password.update')" method="PUT"
                   :message="session('status') === 'password-updated' ? 'Votre mot de passe a été modifié.' : null">
            <x-slot:onglets>
                <x-mc.onglets :onglets="$onglets" actif="Mot de passe" />
            </x-slot:onglets>

            <x-mc.input name="current_password" type="password" label="Mot de passe actuel"
                        bag="updatePassword" required autocomplete="current-password" />

            <x-mc.input name="password" type="password" label="Nouveau mot de passe"
                        bag="updatePassword" required autocomplete="new-password" />

            <x-mc.input name="password_confirmation" type="password" label="Confirmer le nouveau mot de passe"
                        bag="updatePassword" required autocomplete="new-password" />

            <x-slot:actions>
                <x-mc.bouton :href="route('profil.show')">Retour à mon profil</x-mc.bouton>
                <x-mc.bouton type="submit">Changer le mot de passe</x-mc.bouton>
            </x-slot:actions>
        </x-mc.form>
    @endif
@endsection
