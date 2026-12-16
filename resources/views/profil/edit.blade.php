@extends('layout.app', ['title' => 'Modifier mon profil'])

@section('contenu')
    <div class="profil">
        <p><a href="{{ route('profil.show') }}">&larr; Retour à mon profil</a></p>

        <h1>Modifier mon profil</h1>

        {{-- Informations du profil (nom, email, avatar) : route Fortify --}}
        <section class="profil-section">
            <h2>Mes informations</h2>

            @if (session('status') === 'profile-information-updated')
                <p class="alert alert-success" role="status">Votre profil a été mis à jour.</p>
            @endif

            <x-form :action="route('user-profile-information.update')" method="PUT" files>
                <x-form.avatar name="avatar" label="Changer d'avatar" :src="$user->avatarUrl()"
                               bag="updateProfileInformation" />

                <x-form.input name="name" label="Nom" :value="$user->name"
                              bag="updateProfileInformation" required autocomplete="name" />

                <x-form.input name="email" type="email" label="Adresse email" :value="$user->email"
                              bag="updateProfileInformation" required autocomplete="email" />

                <x-form.submit>Enregistrer</x-form.submit>
            </x-form>
        </section>

        {{-- Mot de passe : route Fortify --}}
        <section class="profil-section">
            <h2>Mot de passe</h2>

            @if (session('status') === 'password-updated')
                <p class="alert alert-success" role="status">Votre mot de passe a été modifié.</p>
            @endif

            <x-form :action="route('user-password.update')" method="PUT">
                <x-form.input name="current_password" type="password" label="Mot de passe actuel"
                              bag="updatePassword" required autocomplete="current-password" />

                <x-form.input name="password" type="password" label="Nouveau mot de passe"
                              bag="updatePassword" required autocomplete="new-password" />

                <x-form.input name="password_confirmation" type="password" label="Confirmer le nouveau mot de passe"
                              bag="updatePassword" required autocomplete="new-password" />

                <x-form.submit>Changer le mot de passe</x-form.submit>
            </x-form>
        </section>
    </div>
@endsection
