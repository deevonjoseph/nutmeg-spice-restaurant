@extends('layouts.app', ['title' => 'Service board'])

@section('content')
<section class="admin staff">
    <div class="container">
        <header class="admin-head">
            <p class="eyebrow">Front of house</p>
            <h1>Today at Nutmeg &amp; Spice</h1>
            <p class="admin-head__text">
                {{ $today->format('l j F') }}. Signed in as {{ auth()->user()->name }}.
                The book below is live: a table confirmed here is held, and a seat
                cancelled here is released to the public booking page.
            </p>
        </header>

        @include('staff.partials.nav')

        <div class="admin-stats">
            <article class="admin-stat">
                <span class="admin-stat__label">Parties today</span>
                <strong class="admin-stat__value">{{ $stats['parties'] }}</strong>
                <span class="admin-stat__hint">bookings on the list</span>
            </article>

            <article class="admin-stat">
                <span class="admin-stat__label">Covers today</span>
                <strong class="admin-stat__value">{{ $stats['covers'] }}</strong>
                <span class="admin-stat__hint">seats booked across today</span>
            </article>

            <article class="admin-stat">
                <span class="admin-stat__label">Next arrival</span>
                <strong class="admin-stat__value">{{ $nextArrival ? $nextArrival->formattedTime() : '—' }}</strong>
                <span class="admin-stat__hint">
                    {{ $nextArrival ? $nextArrival->name.' · '.$nextArrival->seatsLabel() : 'No more tables today' }}
                </span>
            </article>

            <article class="admin-stat {{ ($stats['pending'] > 0 || $stats['unreplied'] > 0) ? 'admin-stat--attention' : '' }}">
                <span class="admin-stat__label">Waiting on us</span>
                <strong class="admin-stat__value">{{ $stats['pending'] }}</strong>
                <span class="admin-stat__hint">
                    {{ $stats['unreplied'] }} {{ \Illuminate\Support\Str::plural('message', $stats['unreplied']) }}
                    still to answer
                </span>
            </article>
        </div>

        <div class="row gy-4">
            <div class="col-12 col-lg-7">
                <section class="admin-panel" aria-labelledby="todays-book">
                    <header class="admin-panel__head">
                        <h2 id="todays-book">Today's book</h2>
                        <a href="{{ route('staff.bookings.index') }}">Open the full book</a>
                    </header>

                    @forelse ($todays as $booking)
                        <article class="admin-message staff-booking {{ $booking->isConfirmed() ? 'staff-booking--confirmed' : '' }}">
                            <div>
                                <p class="admin-message__meta">
                                    <strong>{{ $booking->formattedTime() }}</strong>
                                    <span aria-hidden="true">·</span>
                                    <span class="booking-code">{{ $booking->referenceLabel() }}</span>
                                    <span aria-hidden="true">·</span>
                                    {{ $booking->seatsLabel() }}
                                </p>
                                <h3 class="admin-message__subject">{{ $booking->name }}</h3>
                                <p class="staff-booking__contact">
                                    <a href="tel:{{ $booking->phone }}">{{ $booking->phone }}</a>
                                    <span aria-hidden="true">·</span>
                                    <a href="mailto:{{ $booking->email }}">{{ $booking->email }}</a>
                                </p>
                                @if ($booking->notes)
                                    <p class="staff-booking__notes"><strong>Note:</strong> {{ $booking->notes }}</p>
                                @endif
                            </div>

                            <div class="staff-booking__side">
                                <span class="pill {{ $booking->isConfirmed() ? 'pill--ok' : '' }} {{ $booking->isCancelled() ? 'pill--muted' : '' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                                <div class="admin-row-actions">
                                    @include('staff.partials.booking-actions')
                                </div>
                            </div>
                        </article>
                    @empty
                        <p class="admin-empty">No tables booked for today. Walk-ins only.</p>
                    @endforelse
                </section>
            </div>

            <div class="col-12 col-lg-5">
                <section class="admin-panel" aria-labelledby="find-booking">
                    <header class="admin-panel__head">
                        <h2 id="find-booking">Find a booking</h2>
                    </header>

                    <form class="staff-lookup" method="GET" action="{{ route('staff.bookings.index') }}">
                        <label class="form-label" for="booking-code">Guest's booking code</label>
                        <div class="input-group">
                            <input class="form-control" id="booking-code" name="code" type="text"
                                   inputmode="numeric" pattern="[0-9 ]{6,7}" maxlength="7"
                                   placeholder="482 913" autocomplete="off">
                            <button class="btn btn-spice" type="submit">Find table</button>
                        </div>
                        <p class="form-text">The six digits printed on the guest's confirmation.</p>
                    </form>
                </section>

                @if ($nextArrival)
                    <article class="staff-next">
                        <p class="eyebrow">Next table</p>
                        <p class="staff-next__time">{{ $nextArrival->formattedTime() }}</p>
                        <p class="staff-next__name">{{ $nextArrival->name }}</p>
                        <p class="staff-next__meta">
                            {{ $nextArrival->seatsLabel() }}
                            <span aria-hidden="true">·</span>
                            <span class="booking-code">{{ $nextArrival->referenceLabel() }}</span>
                        </p>
                        @if ($nextArrival->notes)
                            <p class="staff-booking__notes">{{ $nextArrival->notes }}</p>
                        @endif
                    </article>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection