<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du produit</title>
</head>
<body>
    <h1>{{ $product->name }}</h1>
    <p><strong>Prix :</strong> {{ $product->price }}</p>
    <p><strong>Quantité :</strong> {{ $product->quantity }}</p>

    <a href="{{ route('products.edit', $product) }}">Modifier</a>
    <a href="{{ route('products.index') }}">Retour à la liste</a>
</body>
</html>