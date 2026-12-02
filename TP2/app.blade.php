@extends('layouts.app')

@section('title', 'Liste des produits')

@section('content')
    <h1>Liste des produits</h1>

    <a href="{{ route('products.create') }}">Ajouter un produit</a>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>
                        <a href="{{ route('products.show', $product) }}">Voir</a>
                        <a href="{{ route('products.edit', $product) }}">Modifier</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucun produit disponible.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection