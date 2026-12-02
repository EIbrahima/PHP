<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un produit</title>
</head>
<body>
    <h1>Ajouter un produit</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf
        <div>
            <label>Nom :</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label>Prix :</label>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}" required>
        </div>
        <div>
            <label>Quantité :</label>
            <input type="number" name="quantity" value="{{ old('quantity') }}" required>
        </div>
        <button type="submit">Enregistrer</button>
    </form>

    <a href="{{ route('products.index') }}">Retour à la liste</a>
</body>
</html>