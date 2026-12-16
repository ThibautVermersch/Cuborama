{{--
    Plan d'une salle avec ses œuvres positionnées dessus.
    Utilisation dans n'importe quelle vue : @include('oeuvres.plan', ['salle' => $salle])

    coord_x / coord_y sont des POURCENTAGES (0 à 100) de la largeur / hauteur du plan.
    Ils désignent le CENTRE de la miniature.
--}}
@php
    // On ne garde que les œuvres qui ont bien des coordonnées
    $oeuvresExposees = $salle->oeuvres->whereNotNull('coord_x')->whereNotNull('coord_y');
@endphp

<div class="plan-salle">
    {{-- Storage::url() transforme "images/salles/salle-1.jpeg" en ".../storage/images/salles/salle-1.jpeg" --}}
    <img class="plan-salle__fond"
         src="{{ \Illuminate\Support\Facades\Storage::url($salle->plan_url) }}"
         alt="Plan de la salle {{ $salle->nom }}">

    @foreach ($oeuvresExposees as $oeuvre)
        <a class="plan-salle__oeuvre"
           style="left: {{ $oeuvre->coord_x }}%; top: {{ $oeuvre->coord_y }}%;"
           href="{{ \Illuminate\Support\Facades\Route::has('oeuvres.show') ? route('oeuvres.show', $oeuvre) : '#' }}"
           title="{{ $oeuvre->nom }} — {{ $oeuvre->auteur }}">
            <img src="{{ \Illuminate\Support\Facades\Storage::url($oeuvre->thumbnail_url) }}"
                 alt="{{ $oeuvre->nom }}">
        </a>
    @endforeach
</div>

@if ($oeuvresExposees->isEmpty())
    <p class="plan-salle__vide">Aucune œuvre n'est exposée dans cette salle pour le moment.</p>
@endif