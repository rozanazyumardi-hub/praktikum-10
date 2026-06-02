@extends('layouts.app')

@section('content')

<section class="py-5">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">

                <h1 class="display-4 fw-bold">
                    Fresh Coffee Every Morning ☕
                </h1>

                <p class="text-secondary mt-3">
                    Nikmati kopi terbaik dengan biji pilihan dari berbagai daerah Indonesia.
                </p>

                <a href="{{ url('/menu') }}" class="btn btn-warning rounded-pill px-4 mt-3">
                    View Menu
                </a>

            </div>

            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93"
                     class="img-fluid rounded-4 shadow">
            </div>

        </div>

    </div>
</section>

@endsection