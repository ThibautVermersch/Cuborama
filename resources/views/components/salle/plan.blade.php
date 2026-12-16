@props(['salle'])

<div class="overflow-x-auto">
    <div class="relative inline-block">
        <img
                class="block"
                src="{{ $salle->plan_url }}"
                alt="Plan de la salle {{ $salle->nom }}"
        >

        @foreach ($salle->oeuvres as $oeuvre)
            <x-salle.oeuvre-vignette :oeuvre="$oeuvre" />
        @endforeach
    </div>
</div>