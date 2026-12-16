@extends("layout.app")

@section("contenu")
    <h1>Les œuvres</h1>

    @if (session('success'))
        <p class="message-succes">{{ session('success') }}</p>
    @endif

    @can('create', App\Models\Oeuvre::class)
        <p><a href="{{ route('oeuvres.create') }}">Créer une œuvre</a></p>
    @endcan

    @if ($oeuvres->isEmpty())
        <p>Aucune œuvre pour le moment.</p>
    @else
        <ul class="liste-oeuvres">
            @foreach ($oeuvres as $oeuvre)
                <li>
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($oeuvre->thumbnail_url) }}"
                         alt="{{ $oeuvre->nom }}" width="80">
                    <a href="{{ route('oeuvres.show', $oeuvre) }}"><strong>{{ $oeuvre->nom }}</strong></a>
                    — {{ $oeuvre->auteur }}
                    {{-- ?-> : si salle est null, on n'essaie pas de lire ->nom (pas d'erreur) --}}
                    <em>({{ $oeuvre->salle?->nom ?? 'non exposée' }})</em>

                    @include('oeuvres.bouton-supprimer', ['oeuvre' => $oeuvre])
                </li>
            @endforeach
        </ul>
    @endif
@endsection