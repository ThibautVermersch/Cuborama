{{--
    En-tête du site : titre et barre de navigation.
    Usage : <x-layout.header/>
--}}
<header>
    <p>Ma super application</p>

    <nav>
        <a href="{{route('accueil')}}">Accueil</a>
        <a href="{{route('test-vite')}}">Test Vite</a>
        <a href="#">Contact</a>

        @auth
            <a href="{{route('profil.show')}}">{{Auth::user()->name}}</a>
            <a href="{{route("logout")}}"
               onclick="document.getElementById('logout').submit(); return false;">Logout</a>
            <form id="logout" action="{{route("logout")}}" method="post">
                @csrf
            </form>
        @else
            <a href="{{route("login")}}">Login</a>
            <a href="{{route("register")}}">Register</a>
        @endauth
    </nav>
</header>
