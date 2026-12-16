{{--
    Formulaire générique.
    Usage : <x-form :action="route('...')" method="PUT" files> ... </x-form>
    - method : GET, POST, PUT, PATCH ou DELETE (les 3 derniers sont simulés avec @method)
    - files  : ajoute enctype="multipart/form-data" pour l'envoi de fichiers
--}}
@props([
    'action',
    'method' => 'POST',
    'files' => false,
])

@php
    $method = strtoupper($method);
    $htmlMethod = $method === 'GET' ? 'GET' : 'POST';
@endphp

<form action="{{ $action }}" method="{{ $htmlMethod }}"
      @if ($files) enctype="multipart/form-data" @endif
      {{ $attributes->merge(['class' => 'form']) }}>
    @if ($method !== 'GET')
        @csrf
    @endif
    @if (! in_array($method, ['GET', 'POST']))
        @method($method)
    @endif

    {{ $slot }}
</form>
