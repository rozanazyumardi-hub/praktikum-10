@extends('layouts.app')

@section('content')

<section class="py-5">
    <div class="container text-center">

        <h1 class="fw-bold mb-4">About CoffeeHouse</h1>

        <p class="text-secondary fs-5">
            CoffeeHouse adalah tempat sederhana untuk menikmati kopi berkualitas
            dengan suasana modern dan nyaman.
        </p>

        <div class="row mt-5 g-4">

            <div class="col-md-4">
                <div class="border rounded-4 p-4">
                    <h2 class="text-warning">10+</h2>
                    <p class="text-secondary">Coffee Variants</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="border rounded-4 p-4">
                    <h2 class="text-info">5K</h2>
                    <p class="text-secondary">Happy Customers</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="border rounded-4 p-4">
                    <h2 class="text-danger">24/7</h2>
                    <p class="text-secondary">Service</p>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection