@extends('layouts.app')

@section('content')

<section class="py-5">
    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-6">

                <div class="bg-black border border-secondary p-5 rounded-4">

                    <h1 class="fw-bold mb-4">Contact Us</h1>

                    <form>

                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control bg-dark text-light border-secondary">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control bg-dark text-light border-secondary">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea rows="5" class="form-control bg-dark text-light border-secondary"></textarea>
                        </div>

                        <button class="btn btn-warning rounded-pill px-4">
                            Send Message
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>
</section>

@endsection