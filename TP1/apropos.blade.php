@extends('layouts.app')

@section('title', 'A propos')

@section('content')
    <h2>{{ $titre }}</h2>
    <p>{{ $description }}</p>
    <a href="{{ route('accueil') }}">Retour a l'accueil</a>
@endsection