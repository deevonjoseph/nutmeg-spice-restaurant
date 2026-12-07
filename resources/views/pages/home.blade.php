@extends('layouts.app', ['title' => 'Home'])

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-12 col-lg-6">
                <p class="eyebrow">St. George's · Grenada</p>
                <h1 class="hero-title">Cooking the island the way our grandmothers did.</h1>
                <p class="hero-text">
                    Oil Down on Sundays, roti at lunch, snapper off the grill and
                    cocoa tea to finish. Everything is made in the kitchen behind
                    the dining room, from recipes that have been in the family
                    for three generations.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a class="btn btn-spice btn-lg" href="{{ url('/menu') }}">See the menu</a>
                    <a class="btn btn-outline-dark btn-lg" href="{{ url('/contact') }}">Book a table</a>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <figure class="hero-figure">
                    <img src="{{ asset('images/hero.jpg') }}" alt="A plate of Oil Down with dumplings and callaloo on a wooden table."
                         class="hero-image" width="640" height="480">
                    <figcaption class="hero-caption">Oil Down, served from noon on Sundays.</figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>

<section class="strip">
    <div class="container">
        <div class="row gy-3 text-center">
            <div class="col-12 col-md-4">
                <p class="strip-label">Kitchen hours</p>
                <p class="strip-value">Mon – Sat, 11:00 – 22:00</p>
            </div>
            <div class="col-12 col-md-4">
                <p class="strip-label">Find us</p>
                <p class="strip-value">12 Carenage Road, St. George's</p>
            </div>
            <div class="col-12 col-md-4">
                <p class="strip-label">Call the kitchen</p>
                <p class="strip-value"><a href="tel:+14734401234">+1 (473) 440-1234</a></p>
            </div>
        </div>
    </div>
</section>
@endsection
