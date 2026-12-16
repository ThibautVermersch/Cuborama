@props(['oeuvre'])

<a
    href="#"
    class="absolute"
    style="left: {{ (int) $oeuvre->coord_x }}px; top: {{ (int) $oeuvre->coord_y }}px;"
    title="{{ $oeuvre->nom }}"
>
    <img
        class="block w-24"
        src="{{ $oeuvre->thumbnail_url }}"
        alt="{{ $oeuvre->nom }}"
    >
</a>