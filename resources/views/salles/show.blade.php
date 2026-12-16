@extends('layout.app')

@section('contenu')
    <x-salle.plan :salle="$salle" />

    <x-salle.navigation :salles="$salle->suivantes" />
@endsection