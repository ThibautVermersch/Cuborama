{{--
    Pied de page du site, façon panneau d'inventaire Minecraft (assorti au header en barre d'inventaire).
    Usage : <x-layout.footer/>
--}}
<footer class="site-footer">
    <div class="site-footer__haut">
        <a href="{{ route('accueil') }}" class="site-footer__marque">
            <span class="site-footer__case">
                <img src="{{ Vite::asset('resources/images/Logo_cuborama_aplats.svg') }}" alt="Logo Cuborama">
            </span>
            <span>
                <strong class="site-footer__nom">Cuborama</strong>
                <small>Une galerie d'art à visiter salle après salle.</small>
            </span>
        </a>

        <nav class="site-footer__nav" aria-label="Liens du pied de page">
            <a href="{{ route('accueil') }}">Accueil</a>
            <a href="{{ route('visite.demarrer') }}">Visite</a>
            @if (Auth::user()?->role === App\Role::ADMIN)
                <a href="{{ route('oeuvres.index') }}">Œuvres</a>
            @endif
            <a href="{{ route('contact') }}">Contact</a>
        </nav>
    </div>

    <div class="site-footer__bas">
        <p>© {{ date('Y') }} Cuborama — Marathon du web</p>
        <p>IUT de Lens</p>
        <p><a href="#" class="site-footer__mention">Mentions légales</a></p>
    </div>
</footer>
