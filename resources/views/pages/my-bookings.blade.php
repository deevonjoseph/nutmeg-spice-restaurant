@extends('layouts.app', ['title' => 'My bookings'])

@section('content')
<section class="page-head">
    <div class="container" data-reveal>
        <p class="eyebrow">Your table</p>
        <h1 class="display-title">My bookings</h1>
        <p class="lead-text">
            Every reservation we hold under <strong>{{ $email }}</strong>, with the
            code to show when you arrive. Booked with a different address?
            <a href="{{ route('book.create') }}">Request another table</a> and use the
            address you signed in with, so it lands here too.
        </p>
    </div>
</section>

<section class="section section--tight-top">
    <div class="container">
        @if ($upcoming->isEmpty() && $past->isEmpty())
            <div class="card empty-state" data-reveal>
                <div class="card-body p-4 p-sm-5 text-center">
                    <h2 class="section-heading">No tables booked yet</h2>
                    <p class="body-text mx-auto">
                        When you request a table on the booking page using
                        <strong>{{ $email }}</strong>, it will appear here with its
                        confirmation code.
                    </p>
                    <a class="btn btn-spice" href="{{ route('book.create') }}">Book a table</a>
                </div>
            </div>
        @else
            <div class="row g-4">
                <div class="col-12 col-lg-7" data-reveal>
                    <h2 class="section-heading">Coming up</h2>

                    @if ($upcoming->isEmpty())
                        <p class="body-text">
                            No tables booked ahead just now. <a href="{{ route('book.create') }}">Request one</a>.
                        </p>
                    @else
                        <div class="my-booking-list">
                            @foreach ($upcoming as $booking)
                                @include('pages.partials.my-booking', ['booking' => $booking])
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="col-12 col-lg-5" data-reveal>
                    <h2 class="section-heading">Earlier visits</h2>

                    @if ($past->isEmpty())
                        <p class="body-text">Nothing in the past yet — this is your first look back.</p>
                    @else
                        <div class="my-booking-list">
                            @foreach ($past as $booking)
                                @include('pages.partials.my-booking', ['booking' => $booking])
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
