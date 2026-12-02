<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le produit</title>
</head>
<body>
    <h1>Modifier le produit</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label>Nom :</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
        </div>
        <div>
            <label>Prix :</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>
        </div>
        <div>
            <label>Quantité :</label>
            <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" required>
        </div>
        <button type="submit">Mettre à jour</button>
    </form>

    <a href="{{ route('products.index') }}">Retour à la liste</a>
</body>
</html>