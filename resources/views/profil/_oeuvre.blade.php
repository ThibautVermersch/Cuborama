<li class="carte-oeuvre">
    <a href="{{ route('oeuvres.show', $oeuvre) }}">
        <img src="{{ asset('storage/' . $oeuvre->thumbnail_url) }}" alt="{{ $oeuvre->nom }}" loading="lazy">
        <p>{{ $oeuvre->nom }}</p>
    </a>
</li>
