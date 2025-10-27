<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Bibliothèque</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <header>
        <h1> Bibliothèque numérique</h1>
        <nav>
            <a href="{{ route('home') }}">Accueil</a>
            <a href="{{ route('documents.create') }}">Ajouter un document</a>
            <a href="{{ route('categories.create') }}">Ajouter une catégorie</a>
            <a href="{{ route('categories.index') }}">liste des Rebrique</a>
            <a href="{{ route('documents.index') }}">liste des documents</a>
            {{-- @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.documents.create') }}">Ajouter un document</a>
                @endif
                <span>Bonjour, {{ auth()->user()->name }}</span>
            @endauth --}}
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} - Bibliothèque Anthtropo</p>
    </footer>
</body>

</html>
