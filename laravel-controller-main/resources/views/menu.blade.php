@extends('layouts.app')

@section('content')

<section class="py-5">
    <div class="container">

        <h1 class="fw-bold mb-5">Our Coffee Menu</h1>

        <div class="row g-4">

            @php
                $menu = [
                    ["Espresso", "Strong and bold coffee shot"],
                    ["Latte", "Smooth coffee with milk"],
                    ["Cappuccino", "Balanced foam and espresso"],
                    ["Americano", "Simple diluted espresso"],
                    ["Mocha", "Coffee with chocolate flavor"],
                    ["Cold Brew", "Slow brewed refreshing coffee"]
                ];
            @endphp

            @foreach ($menu as $item)

                <div class="col-md-4">

                    <div class="card bg-black border-secondary text-light h-100 p-3">

                        <h4>{{ $item[0] }}</h4>
                        <p class="text-secondary">{{ $item[1] }}</p>

                    </div>

                </div>

            @endforeach

        </div>

    </div>
</section>

@endsection