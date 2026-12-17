{{--
    Bouton "Supprimer" d'une oeuvre, affiché seulement si l'utilisateur en a le droit.
    Utilisation : @include('oeuvres.bouton-supprimer', ['oeuvre' => $oeuvre])
--}}
@can('delete', $oeuvre)
    <form action="{{ route('oeuvres.destroy', $oeuvre) }}" method="POST" class="bouton-supprimer"
          onsubmit="return confirm(@js('Supprimer définitivement « ' . $oeuvre->nom . ' » ?'))">
        @csrf
        {{-- Un formulaire HTML ne connaît que GET et POST : @method simule un DELETE --}}
        @method('DELETE')
        <x-mc.bouton type="submit" class="mc-bouton-svg--petit">Supprimer</x-mc.bouton>
    </form>
@endcan
