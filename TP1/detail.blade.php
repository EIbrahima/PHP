@extends('layouts.app')

@section('title', 'Detail du produit')

@section('content')
    <h2>{{ $produit['nom'] }}</h2>
    <p>ID: {{ $produit['id'] }}</p>
    <p>Categorie: {{ $produit['categorie'] }}</p>
    <p>Description: {{ $produit['description'] }}</p>
    <p>
        Prix: {{ $produit['prix'] }} MAD
        @if($produit['prix'] > 5000)
            - Produit cher
        @endif
    </p>
    <p>
        Disponibilite:
        @if($produit['stock'] > 0)
            Disponible ({{ $produit['stock'] }})
        @else
            Rupture de stock
        @endif
    </p>
    <a href="{{ route('produits.index') }}">Retour au catalogue</a>
@endsection