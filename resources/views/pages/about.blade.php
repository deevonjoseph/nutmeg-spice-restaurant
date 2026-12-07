@extends('layouts.app', ['title' => 'About'])

@section('content')
<section class="page-head">
    <div class="container" data-reveal>
        <p class="eyebrow">About us</p>
        <h1 class="display-title">Two tables, one wooden spoon, and a lot of nutmeg.</h1>
        <p class="lead-text">
            The short version of how a kitchen on the Carenage became the place
            Grenadians bring their visitors to.
        </p>
    </div>
</section>

<section class="section section--tight-top">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-12 col-lg-7" data-reveal>
                <img src="{{ asset('images/about.jpg') }}" width="1024" height="768"
                     alt="A wooden dining table laid with plates, cutlery and glasses."
                     class="rounded-image" loading="lazy">
            </div>
            <div class="col-12 col-lg-5" data-reveal>
                <h2 class="section-heading">How it started</h2>
                <p class="body-text">
                    In 2019 Merle Charles set two tables outside her house on
                    Carenage Road and cooked what her mother had cooked for her:
                    Oil Down on Sunday, chicken roti on Wednesday, whatever the
                    market had that morning.
                </p>
                <p class="body-text">
                    Word travelled the way it does in St. George's. By the second
                    year the two tables had become a dining room, and by the third
                    her nephew Antoine had left the hotel kitchen in Toronto to
                    stand at the grill.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section section--tinted">
    <div class="container">
        <div class="section-head" data-reveal>
            <div>
                <p class="eyebrow">What we hold to</p>
                <h2 class="section-heading">Three rules in this kitchen</h2>
            </div>
        </div>

        <div class="row gy-4">
            <div class="col-12 col-md-4" data-reveal>
                <article class="value-card">
                    <span class="value-card__number" aria-hidden="true">01</span>
                    <h3 class="value-card__title">Buy from the island</h3>
                    <p class="body-text">
                        Breadfruit from Sauteurs, fish from the Gouyave co-operative,
                        nutmeg from the estate at Victoria. If it can be grown here,
                        it is bought here.
                    </p>
                </article>
            </div>
            <div class="col-12 col-md-4" data-reveal>
                <article class="value-card">
                    <span class="value-card__number" aria-hidden="true">02</span>
                    <h3 class="value-card__title">Cook it slowly</h3>
                    <p class="body-text">
                        Oil Down takes three hours and is never hurried. Nothing on the
                        menu comes out of a packet, and the gravies are made the day
                        before they are served.
                    </p>
                </article>
            </div>
            <div class="col-12 col-md-4" data-reveal>
                <article class="value-card">
                    <span class="value-card__number" aria-hidden="true">03</span>
                    <h3 class="value-card__title">Feed everybody</h3>
                    <p class="body-text">
                        Half the menu is vegetarian, the pepper sauce is served on the
                        side, and there is always a plate for whoever turns up hungry.
                    </p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row gy-4">
            <div class="col-12 col-lg-6" data-reveal>
                <h2 class="section-heading">The kitchen today</h2>
                <p class="body-text">
                    Six people work here: Merle, Antoine, two line cooks, a
                    dishwasher who has been here since the first week, and a
                    server who remembers every regular's order. We open at eleven,
                    serve until ten, and close on Sundays so the team can rest.
                </p>
                <dl class="facts">
                    <div><dt>Seating</dt><dd>40 indoors, 12 on the veranda</dd></div>
                    <div><dt>Opened</dt><dd>March 2019</dd></div>
                    <div><dt>Average price</dt><dd>EC$24 per main</dd></div>
                    <div><dt>Payment</dt><dd>Cash and card</dd></div>
                </dl>
            </div>
            <div class="col-12 col-lg-6" data-reveal>
                <img src="{{ asset('images/gallery-05.jpg') }}" width="1024" height="789"
                     alt="Fresh nutmeg seeds and split cocoa pods side by side."
                     class="rounded-image" loading="lazy">
            </div>
        </div>
    </div>
</section>

<section class="cta-band">
    <div class="container text-center" data-reveal>
        <h2 class="cta-band__title">Come and eat with us</h2>
        <p class="cta-band__text">The menu changes with the market, so it is worth a look before you come.</p>
        <a class="btn btn-light btn-lg" href="{{ route('menu') }}">See the menu</a>
    </div>
</section>
@endsection
