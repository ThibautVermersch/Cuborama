{{--
    En-tête du site : logo à gauche et barre de navigation (style "liquid glass").
    Usage : <x-layout.header/>
--}}
<header class="site-header">
    <a href="{{route('accueil')}}" class="site-header__logo" aria-label="Accueil {{ config('app.name') }}">
        <img src="{{ Vite::asset('resources/images/Logo_cuborama_aplats.svg') }}" alt="Logo Cuborama">
    </a>

    <nav class="site-header__nav">
        <a href="{{route('accueil')}}" @class(['is-active' => request()->routeIs('accueil')])>Accueil</a>
        {{-- La liste de toutes les œuvres est réservée à l'administrateur --}}
        @if (Auth::user()?->role === App\Role::ADMIN)
            <a href="{{route('oeuvres.index')}}" @class(['is-active' => request()->routeIs('oeuvres.*')])>Œuvres</a>
        @endif
        <a href="{{route('contact')}}" @class(['is-active' => request()->routeIs('contact')])>Contact</a>

        @auth
            {{-- Menu déroulant de l'utilisateur : s'ouvre au survol ou au clic (focus) --}}
            <div class="menu-user">
                <button type="button" @class(['menu-user__bouton', 'is-active' => request()->routeIs('profil.*')])
                        aria-haspopup="true">
                    <img src="{{ Auth::user()->avatarUrl() }}" alt="" class="menu-user__avatar">
                    {{Auth::user()->name}}
                    <span class="menu-user__fleche" aria-hidden="true">▾</span>
                </button>

                <div class="menu-user__liste">
                    <a href="{{route('profil.show')}}">Mon profil</a>
                    @can('viewAny', App\Models\Tag::class)
                        <a href="{{ route('tags.index') }}">Gérer les tags</a>
                    @endcan
                    <form action="{{route("logout")}}" method="post">
                        @csrf
                        <button type="submit" class="menu-user__logout">Déconnexion</button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{route("login")}}">Connexion</a>
            <a href="{{route("register")}}">Inscription</a>
        @endauth
    </nav>
</header>
