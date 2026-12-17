@extends('layout.app')

@section('contenu')
    {{-- Les salles avec une dimension ont leur propre décor (Aether, Nether, End).
         Les autres ont un design de base au style Minecraft (salles/base.blade.php). --}}
    @if ($salle->dimension === 'aether')
        @include('salles.aether')
    @elseif ($salle->dimension === 'nether')
        @include('salles.nether')
    @elseif ($salle->dimension === 'end')
        @include('salles.end')
    @else
        @include('salles.base')
    @endif
@endsection
