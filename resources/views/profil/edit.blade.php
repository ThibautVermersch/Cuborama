@extends('layout.app', ['title' => 'Modifier mon profil'])

@section('contenu')
    {{-- Informations du profil (nom, email, avatar) : route Fortify --}}
    <x-mc.form :action="route('user-profile-information.update')" method="PUT" files titre="Mes informations"
               :message="session('status') === 'profile-information-updated' ? 'Votre profil a été mis à jour.' : null">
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

    {{-- Mot de passe : route Fortify --}}
    <x-mc.form :action="route('user-password.update')" method="PUT" titre="Mot de passe"
               :message="session('status') === 'password-updated' ? 'Votre mot de passe a été modifié.' : null">
        <x-mc.input name="current_password" type="password" label="Mot de passe actuel"
                    bag="updatePassword" required autocomplete="current-password" />

        <x-mc.input name="password" type="password" label="Nouveau mot de passe"
                    bag="updatePassword" required autocomplete="new-password" />

        <x-mc.input name="password_confirmation" type="password" label="Confirmer le nouveau mot de passe"
                    bag="updatePassword" required autocomplete="new-password" />

        <x-slot:actions>
            <x-mc.bouton type="submit" large>Changer le mot de passe</x-mc.bouton>
        </x-slot:actions>
    </x-mc.form>
@endsection
