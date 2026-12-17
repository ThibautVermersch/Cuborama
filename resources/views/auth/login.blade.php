@extends("layout.app")

@section('contenu')
    <x-mc.form :action="route('login')" titre="Connexion" :message="session('status')">
        <x-mc.input type="email" name="email" label="Email" required autofocus autocomplete="email" />

        <x-mc.input type="password" name="password" label="Mot de passe" required autocomplete="current-password" />

        {{-- Fortify attend le champ "remember" --}}
        <x-mc.checkbox name="remember" label="Se souvenir de moi" :checked="(bool) old('remember')" />

        <x-slot:actions>
            <x-mc.bouton :href="route('register')">Créer un compte</x-mc.bouton>
            <x-mc.bouton type="submit">Se connecter</x-mc.bouton>
        </x-slot:actions>
    </x-mc.form>
@endsection
