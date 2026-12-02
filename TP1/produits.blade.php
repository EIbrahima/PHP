@extends('layouts.app')

@section('title', 'Produits')

@section('content')
    <h2>Liste des produits</h2>

    <p>
        Trier par :
        <a href="{{ route('produits.index', ['tri' => 'nom', 'ordre' => 'asc']) }}">Nom (A-Z)</a> |
        <a href="{{ route('produits.index', ['tri' => 'nom', 'ordre' => 'desc']) }}">Nom (Z-A)</a> |
        <a href="{{ route('produits.index', ['tri' => 'prix', 'ordre' => 'asc']) }}">Prix croissant</a> |
        <a href="{{ route('produits.index', ['tri' => 'prix', 'ordre' => 'desc']) }}">Prix decroissant</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Categorie</th>
                <th>Prix</th>
                <th>Disponibilite</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produits as $produit)
                <tr>
                    <td>{{ $produit['id'] }}</td>
                    <td>{{ $produit['nom'] }}</td>
                    <td>{{ $produit['categorie'] }}</td>
                    <td>
                        {{ $produit['prix'] }} MAD
                        @if($produit['prix'] > 5000)
                            - Produit cher
                        @endif
                    </td>
                    <td>
                        @if($produit['stock'] > 0)
                            Disponible ({{ $produit['stock'] }})
                        @else
                            Rupture de stock
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('produits.detail', ['id' => $produit['id']]) }}">Voir détail</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection