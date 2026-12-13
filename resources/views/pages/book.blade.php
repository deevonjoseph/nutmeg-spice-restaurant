@extends('layouts.app', ['title' => 'Book a table'])

@section('content')
<section class="page-head">
    <div class="container" data-reveal>
        <p class="eyebrow">Reservations</p>
        <h1 class="display-title">Book a table</h1>
        <p class="lead-text">
            Pick a date and tell us how many are coming. We only offer the times
            that can actually seat your party, so what you see is what is free.
        </p>
    </div>
</section>

<section class="section section--tight-top">
    <div class="container">
        <div class="row gy-5">
            <div class="col-12 col-lg-7" data-reveal>
                <div class="card form-card">
                    <div class="card-body p-4 p-sm-5">
                        <h2 class="section-heading">When are you coming?</h2>

                        {{-- Step one: the date and the party size. Changing
                             either one asks the server which times are still
                             free. With JavaScript off this form simply
                             re-loads the page with the new choices. --}}
                        <form method="GET" action="{{ route('book.create') }}"
                              class="booking-controls"
                              data-booking-controls
                              data-availability-url="{{ route('book.availability') }}">
                            <div class="row g-3 align-items-end">
                                <div class="col-12 col-sm-6 col-lg-5">
                                    <label class="form-label" for="booking_date">Date</label>
                                    <input type="date" name="booking_date" id="booking_date"
                                           class="form-control"
                                           value="{{ $date }}"
                                           min="{{ $minDate }}" max="{{ $maxDate }}" required>
                                </div>

                                <div class="col-12 col-sm-6 col-lg-3">
                                    <label class="form-label" for="party_size">Guests</label>
                                    <select name="party_size" id="party_size" class="form-select">
                                        @for ($size = $minParty; $size <= $maxParty; $size++)
                                            <option value="{{ $size }}" @selected($size === $partySize)>
                                                {{ $size }} {{ \Illuminate\Support\Str::plural('guest', $size) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>

                                <div class="col-12 col-lg-4">
                                    <button type="submit" class="btn btn-outline-dark w-100"
                                            data-booking-check>Check times</button>
                                </div>
                            </div>

                            <p class="form-text mt-2">
                                We take bookings up to {{ \Illuminate\Support\Carbon::parse($maxDate)->format('j M Y') }}.
                                Larger parties are welcome — <a href="{{ route('contact') }}">write to us</a>.
                            </p>
                        </form>

                        <hr class="booking-divider">

                        {{-- Step two: choose a time and leave your details. --}}
                        <form method="POST" action="{{ route('book.store') }}"
                              novalidate data-validate data-booking-form>
                            @csrf

                            <input type="hidden" name="booking_date" value="{{ $date }}" data-booking-date>
                            <input type="hidden" name="party_size" value="{{ $partySize }}" data-booking-party>

                            <fieldset class="booking-slots">
                                <legend class="form-label">Choose a time</legend>

                                <div class="slot-grid" data-booking-slot-list aria-live="polite">
                                    @forelse ($slots as $slot)
                                        <label class="slot-chip">
                                            <input type="radio" name="booking_time" value="{{ $slot['time'] }}"
                                                   @checked($selectedTime === $slot['time']) required>
                                            <span class="slot-chip__time">{{ $slot['label'] }}</span>
                                            <span class="slot-chip__seats">{{ $slot['seats_left'] }} left</span>
                                        </label>
                                    @empty
                                        <p class="booking-empty">
                                            No tables are free for that party on that day.
                                            Try another date, or a smaller party.
                                        </p>
                                    @endforelse
                                </div>

                                {{-- Shown by js/app.js when the form is sent
                                     without a time chosen. The radios are
                                     invisible, so without this the button
                                     simply appears to do nothing. --}}
                                <p class="slot-error" data-booking-slot-error role="alert" hidden>
                                    Please choose one of the times above — pick any that still have seats.
                                </p>

                                <p class="form-text" data-booking-status role="status"></p>
                                @error('booking_time')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </fieldset>

                            <div class="row g-3 mt-1">
                                <div class="col-12 col-sm-6">
                                    <label class="form-label" for="name">Your name</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', $name) }}"
                                           class="form-control @error('name') is-invalid @enderror"
                                           autocomplete="name" required minlength="2" maxlength="80">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6">
                                    <label class="form-label" for="email">Email address</label>
                                    <input type="email" name="email" id="email" value="{{ old('email', $email) }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           autocomplete="email" required maxlength="255">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6">
                                    <label class="form-label" for="phone">Phone</label>
                                    <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           autocomplete="tel" required minlength="7" maxlength="40"
                                           placeholder="+1 (473) 440-1234">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 col-sm-6">
                                    <label class="form-label" for="notes">Anything we should know?
                                        <span class="form-text">(optional)</span>
                                    </label>
                                    <input type="text" name="notes" id="notes" value="{{ old('notes') }}"
                                           class="form-control @error('notes') is-invalid @enderror"
                                           maxlength="500" placeholder="Birthday, high chair, allergies…">
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-spice btn-lg">Request this table</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5" data-reveal>
                <aside class="info-panel">
                    <h2 class="section-heading">How it works</h2>

                    <p class="body-text">
                        We seat by the clock: each time below can hold up to
                        {{ $capacity }} guests across the room. When the seats at
                        a time are taken, that time disappears from the list, so a
                        table is never offered twice.
                    </p>

                    <h3 class="info-panel__subhead">Seating times</h3>
                    <table class="hours-table">
                        <tbody>
                            @foreach ($week as $day)
                                <tr>
                                    <th scope="row">{{ $day['day'] }}</th>
                                    <td>{{ $day['hours'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <h3 class="info-panel__subhead">Good to know</h3>
                    <p class="body-text">
                        Your request is held as <strong>pending</strong> until the
                        kitchen confirms it. When you arrive, show the
                        <strong>booking code</strong> from your confirmation — it is how
                        the host finds your table. Need to change something?
                        <a href="{{ route('contact') }}">Send us a note</a> or call the
                        number below.
                    </p>

                    <address class="info-panel__block mt-3">
                        <a href="tel:+14734401234">+1 (473) 440-1234</a><br>
                        <a href="mailto:kitchen@nutmegspice.gd">kitchen@nutmegspice.gd</a>
                    </address>
                </aside>
            </div>
        </div>
    </div>
</section>

{{-- The confirmation a guest sees the moment a table is requested. The Ajax
     handler in js/app.js fills in the message and the details and opens it;
     with scripting off the page reloads and the flash message at the top of
     the page does the same job. --}}
<div class="modal fade booking-modal" id="bookingConfirmed" tabindex="-1"
     aria-labelledby="bookingConfirmedTitle" aria-hidden="true" data-booking-modal>
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body p-4 p-sm-5 text-center">
                <span class="booking-modal__mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="30" height="30" fill="none"
                         stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5"></path>
                    </svg>
                </span>

                <h2 class="booking-modal__title" id="bookingConfirmedTitle">Table requested</h2>

                <p class="body-text booking-modal__message" data-booking-modal-message>
                    Thank you — your table is requested. Show your booking code when you arrive
                    and we will take you to your table.
                </p>

                {{-- The code is filled in by js/app.js from the server's answer.
                     With scripting off the flash message carries the same code. --}}
                <p class="booking-modal__code" data-booking-modal-code hidden>
                    <span class="booking-modal__code-label">Booking code</span>
                    <strong data-booking-modal-code-value>000 000</strong>
                </p>

                <dl class="booking-modal__details" data-booking-modal-details hidden></dl>

                <button type="button" class="btn btn-spice btn-lg mt-2" data-bs-dismiss="modal">Done</button>
            </div>
        </div>
    </div>
</div>
@endsection
