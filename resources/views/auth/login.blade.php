@extends("layout.app")

@section('contenu')

    <form action="{{route("login")}}" method="post">
        @csrf
        <input type="email" name="email" required placeholder="Email" /><br />
        <input type="password" name="password" required placeholder="Mots de passes" /><br />
        Remember me<input type="checkbox" name="Se souvenir de moi"   /><br />
        <input type="submit" /><br />
    </form>
@endsection