<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        nav {
            background: #0f4c81;
            padding: 15px;
        }
        nav a {
            color: white;
            margin-right: 20px;
            text-decoration: none;
        }
        main {
            margin-top: 30px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Catalogue Informatique</h1>
    </header>

    <nav>
        <a href="{{ route('accueil') }}">Accueil</a>
        <a href="{{ route('produits.index') }}">Produits</a>
        <a href="{{ route('apropos') }}">A propos</a>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <hr>
        <p>HESTIM - Developpement Web Full Stack | Elhadj Ibrahima Diallo - 3IIIA</p>
    </footer>
</body>
</html>