@extends("layout.app")

@section("contenu")
    @php
        // Nombre en emojis "touches" : 12 -> 1️⃣2️⃣ (chiffre + U+FE0F + U+20E3)
        $enEmoji = fn (int $nombre) => collect(str_split((string) $nombre))
            ->map(fn ($chiffre) => $chiffre . "\u{FE0F}\u{20E3}")
            ->join('');
    @endphp

    {{-- ----- Ajouter un tag ----- --}}
    <x-mc.form :action="route('tags.store')" titre="Gestion des tags" :message="session('success')">
        <x-mc.input name="intitule" label="Nouveau tag" maxlength="20" required />

        <x-slot:actions>
            <x-mc.bouton type="submit" large>Ajouter</x-mc.bouton>
        </x-slot:actions>
    </x-mc.form>

    {{-- ----- Liste des tags : un "progrès" Minecraft par tag ----- --}}
    <section class="mc-progres-liste" aria-label="Liste des tags">
        @if ($tags->isEmpty())
            <p class="mc-champ__aide">Aucun tag pour le moment.</p>
        @else
            <ul class="mc-progres-grille">
                @foreach ($tags as $tag)
                    <li class="mc-progres">
                        {{-- Case d'inventaire : nombre d'œuvres qui ont ce tag, en emojis --}}
                        <span class="mc-progres__icone" aria-hidden="true"
                              title="{{ $tag->oeuvres_count }} œuvre(s) avec ce tag">{{ $enEmoji($tag->oeuvres_count) }}</span>
                        <span class="mc-lecteur-ecran">{{ $tag->oeuvres_count }} œuvre(s) avec ce tag</span>

                        <div class="mc-progres__texte">
                            <p class="mc-progres__titre">Tag réalisé !</p>
                            <h2 class="mc-progres__nom">{{ $tag->intitule }}</h2>
                        </div>

                        <div class="mc-progres__actions">
                            <x-mc.bouton :href="route('tags.edit', $tag)" class="mc-bouton-svg--petit">Modifier</x-mc.bouton>

                            <form action="{{ route('tags.destroy', $tag) }}" method="POST"
                                  onsubmit="return confirm(@js(
                                          'Supprimer le tag « ' . $tag->intitule . ' » ?'
                                          . ($tag->oeuvres_count > 0 ? ' Il sera retiré de ' . $tag->oeuvres_count . ' œuvre(s).' : '')
                                      ))">
                                @csrf
                                @method('DELETE')
                                <x-mc.bouton type="submit" class="mc-bouton-svg--petit">Supprimer</x-mc.bouton>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
