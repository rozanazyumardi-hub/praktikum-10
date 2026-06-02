<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    data-bs-theme="{{ app('settings')['theme'] ?? 'dark' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'TravelSpace') }}</title>

    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body class="d-flex flex-column min-vh-100 bg-black text-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark py-3">
        <div class="container">

            <a href="{{ url('/') }}"
                class="navbar-brand fw-bold fs-4">

                <i class="bi bi-globe-asia-australia text-warning me-2"></i>
                {{ config('app.name') }}

            </a>

            <div class="ms-auto d-flex gap-2">

                @guest
                    <a href="{{ route('login') }}"
                        class="btn btn-outline-light btn-sm rounded-pill px-4">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="btn btn-warning btn-sm rounded-pill px-4">
                        Join
                    </a>
                @else
                    <a href="{{ route('dashboard') }}"
                        class="btn btn-warning btn-sm rounded-pill px-4">
                        Dashboard
                    </a>
                @endguest

            </div>

        </div>
    </nav>

    <!-- Hero -->
    <main class="flex-grow-1">

        <section class="py-5">

            <div class="container">

                <div class="row align-items-center g-5">

                    <!-- Text -->
                    <div class="col-lg-6">

                        <span class="text-warning fw-semibold">
                            Explore The World
                        </span>

                        <h1 class="display-2 fw-bold mt-3 mb-4">
                            Discover Amazing Places Around You
                        </h1>

                        <p class="text-secondary fs-5 mb-4">
                            Find beautiful destinations, hidden gems,
                            and unforgettable travel experiences
                            in one platform.
                        </p>

                        <div class="d-flex gap-3">

                            <a href="{{ route('register') }}"
                                class="btn btn-warning rounded-pill px-4 py-2">

                                Start Exploring

                            </a>

                            <a href="#destinations"
                                class="btn btn-outline-light rounded-pill px-4 py-2">

                                View Places

                            </a>

                        </div>

                    </div>

                    <!-- Image Cards -->
                    <div class="col-lg-6">

                        <div class="row g-4">

                            <div class="col-6">

                                <div class="card border-0 overflow-hidden rounded-4 bg-dark text-white shadow-lg">

                                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e"
                                        class="card-img"
                                        style="height: 320px; object-fit: cover; opacity: 0.8;">

                                    <div class="card-img-overlay d-flex align-items-end">

                                        <div>
                                            <h5 class="fw-bold mb-1">
                                                Bali Beach
                                            </h5>

                                            <small>
                                                Indonesia
                                            </small>
                                        </div>

                                    </div>

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="card border-0 overflow-hidden rounded-4 bg-dark text-white shadow-lg mb-4">

                                    <img src="https://images.unsplash.com/photo-1493246507139-91e8fad9978e"
                                        class="card-img"
                                        style="height: 150px; object-fit: cover; opacity: 0.8;">

                                    <div class="card-img-overlay d-flex align-items-end">

                                        <div>
                                            <h6 class="fw-bold mb-0">
                                                Mountain
                                            </h6>
                                        </div>

                                    </div>

                                </div>

                                <div class="card border-0 overflow-hidden rounded-4 bg-dark text-white shadow-lg">

                                    <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee"
                                        class="card-img"
                                        style="height: 150px; object-fit: cover; opacity: 0.8;">

                                    <div class="card-img-overlay d-flex align-items-end">

                                        <div>
                                            <h6 class="fw-bold mb-0">
                                                Forest Trip
                                            </h6>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- Destination Section -->
        <section id="destinations" class="py-5">

            <div class="container">

                <div class="d-flex justify-content-between align-items-center mb-5">

                    <div>
                        <h2 class="fw-bold">
                            Popular Destinations
                        </h2>

                        <p class="text-secondary mb-0">
                            Most visited places this month
                        </p>
                    </div>

                    <a href="#"
                        class="text-warning text-decoration-none">
                        See All
                    </a>

                </div>

                <div class="row g-4">

                    <div class="col-md-4">

                        <div class="bg-dark rounded-4 p-4 h-100 border border-secondary">

                            <i class="bi bi-airplane-engines fs-1 text-warning"></i>

                            <h4 class="mt-3">
                                Easy Booking
                            </h4>

                            <p class="text-secondary">
                                Book trips and destinations quickly
                                with a modern interface.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="bg-dark rounded-4 p-4 h-100 border border-secondary">

                            <i class="bi bi-compass fs-1 text-info"></i>

                            <h4 class="mt-3">
                                Smart Navigation
                            </h4>

                            <p class="text-secondary">
                                Explore routes and travel spots
                                more efficiently.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="bg-dark rounded-4 p-4 h-100 border border-secondary">

                            <i class="bi bi-stars fs-1 text-danger"></i>

                            <h4 class="mt-3">
                                Premium Experience
                            </h4>

                            <p class="text-secondary">
                                Enjoy a modern and elegant travel
                                platform experience.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer class="border-top border-secondary py-4">

        <div class="container d-flex justify-content-between">

            <small class="text-secondary">
                © {{ date('Y') }} {{ config('app.name') }}
            </small>

            <div class="d-flex gap-3">

                <a href="#"
                    class="text-secondary text-decoration-none">
                    Instagram
                </a>

                <a href="#"
                    class="text-secondary text-decoration-none">
                    Twitter
                </a>

                <a href="#"
                    class="text-secondary text-decoration-none">
                    Contact
                </a>

            </div>

        </div>

    </footer>

</body>
</html>