{{-- Œuvre accrochée comme un tableau Minecraft, avec son nom en infobulle d'objet --}}
<li>
    <a href="{{ route('oeuvres.show', $oeuvre) }}" class="mc-profil__lien-oeuvre">
        <figure class="mc-tableau">
            <div class="mc-tableau__cadre">
                <img src="{{ asset('storage/' . $oeuvre->thumbnail_url) }}" alt="{{ $oeuvre->nom }}" loading="lazy">
            </div>
            <figcaption class="mc-tableau__nom">{{ $oeuvre->nom }}</figcaption>
        </figure>
    </a>
</li>
