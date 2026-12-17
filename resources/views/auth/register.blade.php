@extends("layout.app")

@section('contenu')
    <x-mc.form :action="route('register')" titre="Inscription">
        <x-mc.input name="name" label="Nom" required autofocus autocomplete="name" />

        <x-mc.input type="email" name="email" label="Email" required autocomplete="email" />

        <x-mc.input type="password" name="password" label="Mot de passe" required autocomplete="new-password" />

        <x-mc.input type="password" name="password_confirmation" label="Confirmer le mot de passe" required autocomplete="new-password" />

        <x-slot:actions>
            <x-mc.bouton :href="route('login')">Déjà un compte ? Se connecter</x-mc.bouton>
            <x-mc.bouton type="submit">Créer mon compte</x-mc.bouton>
        </x-slot:actions>
    </x-mc.form>
@endsection
