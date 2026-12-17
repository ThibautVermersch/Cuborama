@extends("layout.app")

@section('contenu')
<form action="{{route("register")}}" method="post">
    @csrf
    <input type="text" name="name" required placeholder="Nom" /><br />
    <input type="email" name="email" required placeholder="Email" /><br />
    <input type="password" name="password" required placeholder="Mots de passes " /><br />
    <input type="password" name="password_confirmation" required placeholder="Mots de passes" /><br />
    <input type="submit" /><br />
</form>
Déjà un compte ? <a href="{{route("login")}}">Connectez vous</a>

@endsection
