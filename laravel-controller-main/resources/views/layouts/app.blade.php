<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee House</title>

    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body class="bg-dark text-light d-flex flex-column min-vh-100">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark border-bottom border-secondary">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ url('/') }}">
            ☕ CoffeeHouse
        </a>

        <div class="ms-auto d-flex gap-3">
            <a href="{{ url('/') }}" class="nav-link text-light">Home</a>
            <a href="{{ url('/menu') }}" class="nav-link text-light">Menu</a>
            <a href="{{ url('/about') }}" class="nav-link text-light">About</a>
            <a href="{{ url('/contact') }}" class="nav-link text-light">Contact</a>
        </div>

    </div>
</nav>

<!-- CONTENT -->
<main class="flex-grow-1">
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="border-top border-secondary py-3 text-center">
    <small class="text-secondary">
        © {{ date('Y') }} CoffeeHouse
    </small>
</footer>

</body>
</html>