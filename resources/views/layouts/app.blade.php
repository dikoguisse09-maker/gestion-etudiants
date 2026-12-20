<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gestion des étudiants')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;1,500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/luxury.css') }}">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('etudiants.index') }}">
            Gestion des <span>étudiants</span>
        </a>
        <div class="navbar-nav flex-row gap-3">
            <a href="{{ route('etudiants.index') }}" @class(['nav-link', 'active' => request()->routeIs('etudiants.*')])>Étudiants</a>
            <a href="{{ route('classes.index') }}" @class(['nav-link', 'active' => request()->routeIs('classes.*')])>Classes</a>
            <a href="{{ route('filieres.index') }}" @class(['nav-link', 'active' => request()->routeIs('filieres.*')])>Filières</a>
        </div>
    </div>
</nav>

<main class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>