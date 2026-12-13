@extends('layouts.app', ['title' => 'Home'])

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-12 col-lg-6" data-reveal>
                <p class="eyebrow">St. George's · Grenada</p>
                <h1 class="hero-title">Cooking the island the way our grandmothers did.</h1>
                <p class="hero-text">
                    Oil Down on Sundays, roti at lunch, snapper off the grill and cocoa
                    tea to finish. Everything is made in the kitchen behind the dining
                    room, from recipes that have been in the family for three
                    generations.
                </p>

                <p class="open-status" data-open-now role="status" tabindex="0"
                   data-tooltip="The kitchen's hours are calculated in Grenada time. Grenada does not observe daylight saving.">
                    <span class="open-dot" aria-hidden="true"></span>
                    <span data-open-text>Checking the kitchen hours…</span>
                </p>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a class="btn btn-spice btn-lg" href="{{ route('menu') }}">See the menu</a>
                    <a class="btn btn-outline-dark btn-lg" href="{{ route('book.create') }}">Book a table</a>
                </div>
            </div>

            <div class="col-12 col-lg-6" data-reveal>
                <figure class="hero-figure">
                    <img src="{{ asset('images/hero.jpg') }}" width="1024" height="681"
                         alt="A seafood platter of grilled fish, prawns and salad served on a white plate."
                         class="hero-image" loading="eager">
                    <figcaption class="hero-caption">From the grill, every afternoon.</figcaption>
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
                <p class="strip-value">Mon – Sat, 11:00 AM – 10:00 PM</p>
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

<section class="section">
    <div class="container">
        <div class="section-head" data-reveal>
            <div>
                <p class="eyebrow">From the menu</p>
                <h2 class="section-heading">What the kitchen is cooking</h2>
            </div>
            <a class="link-arrow" href="{{ route('menu') }}">Full menu</a>
        </div>

        <div class="row gy-4">
            @foreach ($featured as $dish)
                <div class="col-12 col-md-4" data-reveal>
                    <article class="dish-card">
                        @if ($dish->image)
                            <img class="dish-card__image" src="{{ asset('images/'.$dish->image) }}"
                                 alt="{{ $dish->name }} served on a plate." loading="lazy" width="400" height="300">
                        @endif
                        <div class="dish-card__body">
                            <p class="dish-card__meta">
                                {{ $dish->category->name }}
                                <span class="dish-card__price">{{ $dish->formattedPrice() }}</span>
                            </p>
                            <h3 class="dish-card__title">{{ $dish->name }}</h3>
                            <p class="dish-card__text">{{ $dish->description }}</p>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section section--tinted">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-12 col-lg-6" data-reveal>
                <img src="{{ asset('images/about.jpg') }}" width="1024" height="768"
                     alt="A wooden dining table laid with plates, cutlery and glasses." class="rounded-image"
                     loading="lazy">
            </div>
            <div class="col-12 col-lg-6" data-reveal>
                <p class="eyebrow">Our story</p>
                <h2 class="section-heading">A kitchen on the Carenage since 2019</h2>
                <p class="body-text">
                    Nutmeg &amp; Spice began as two tables outside Auntie Merle's house.
                    Today the dining room seats forty, but the pots, the wooden spoon and
                    the recipes have not changed. We buy from the Saturday market at
                    Gouyave and grind our nutmeg the same morning it is used.
                </p>
                <a class="link-arrow" href="{{ route('about') }}">Read the whole story</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head" data-reveal>
            <div>
                <p class="eyebrow">The gallery</p>
                <h2 class="section-heading">A look around the place</h2>
            </div>
            <a class="link-arrow" href="{{ route('gallery') }}">All photos</a>
        </div>

        <div class="gallery-preview">
            {{-- Each preview stacks two photographs: the one shown at rest and a
                 second one that cross-fades in on hover or keyboard focus. The
                 second is decorative (aria-hidden) because the first already
                 carries the description for screen readers. --}}
            @foreach ([
                ['file' => 'gallery-01.jpg', 'hover' => 'gallery-02.jpg',
                 'alt' => 'A plate of pan-seared red snapper with a wedge of lime.'],
                ['file' => 'gallery-05.jpg', 'hover' => 'gallery-04.jpg',
                 'alt' => 'Fresh nutmeg seeds and split cocoa pods side by side.'],
                ['file' => 'gallery-06.jpg', 'hover' => 'gallery-03.jpg',
                 'alt' => 'The dining room, with wooden tables set and lamps above them.'],
            ] as $shot)
                <figure class="hover-swap" data-reveal tabindex="0"
                        data-tooltip="Hover or focus to see another photograph">
                    <img src="{{ asset('images/'.$shot['file']) }}" alt="{{ $shot['alt'] }}"
                         class="hover-swap__image" loading="lazy" width="400" height="300">
                    <img src="{{ asset('images/'.$shot['hover']) }}" alt="" aria-hidden="true"
                         class="hover-swap__image hover-swap__image--hover"
                         loading="lazy" width="400" height="300" decoding="async">
                </figure>
            @endforeach
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center" data-reveal>
        <h2 class="cta-band__title">Save a table</h2>
        <p class="cta-band__text">
            Walk-ins are welcome, but a call ahead is safer on a Friday.
        </p>
        <a class="btn btn-light btn-lg" href="{{ route('contact') }}">Contact the kitchen</a>
    </div>
</section>
@endsection
