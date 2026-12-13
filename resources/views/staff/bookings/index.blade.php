@extends('layouts.app', ['title' => 'Reservations'])

@section('content')
<section class="admin staff">
    <div class="container">
        <header class="admin-head">
            <p class="eyebrow">Front of house</p>
            <h1>The reservation book</h1>
            <p class="admin-head__text">
                The same book the owner sees, trimmed to what the floor needs.
                Find a guest by the code on their confirmation, then confirm the
                table or release it.
            </p>
        </header>

        @include('staff.partials.nav')

        <div class="admin-stats">
            <article class="admin-stat {{ $stats['pending'] > 0 ? 'admin-stat--attention' : '' }}">
                <span class="admin-stat__label">Awaiting a table</span>
                <strong class="admin-stat__value">{{ $stats['pending'] }}</strong>
                <span class="admin-stat__hint">pending requests</span>
            </article>

            <article class="admin-stat">
                <span class="admin-stat__label">Confirmed</span>
                <strong class="admin-stat__value">{{ $stats['confirmed'] }}</strong>
                <span class="admin-stat__hint">tables held</span>
            </article>

            <article class="admin-stat">
                <span class="admin-stat__label">Seats booked</span>
                <strong class="admin-stat__value">{{ $stats['covers'] }}</strong>
                <span class="admin-stat__hint">across live bookings</span>
            </article>
        </div>

        @if ($lookup)
            <section class="staff-lookup-result" aria-labelledby="lookup-heading">
                <header class="admin-panel__head">
                    <h2 id="lookup-heading">Found a table</h2>
                    <a href="{{ route('staff.bookings.index', ['view' => $view]) }}">Clear search</a>
                </header>

                <article class="admin-message staff-booking {{ $lookup->isConfirmed() ? 'staff-booking--confirmed' : '' }}">
                    <div>
                        <p class="admin-message__meta">
                            <strong>{{ $lookup->booking_date->format('D j M Y') }}</strong>
                            <span aria-hidden="true">·</span>
                            {{ $lookup->formattedTime() }}
                            <span aria-hidden="true">·</span>
                            <span class="booking-code">{{ $lookup->referenceLabel() }}</span>
                            <span aria-hidden="true">·</span>
                            {{ $lookup->seatsLabel() }}
                        </p>
                        <h3 class="admin-message__subject">{{ $lookup->name }}</h3>
                        <p class="staff-booking__contact">
                            <a href="tel:{{ $lookup->phone }}">{{ $lookup->phone }}</a>
                            <span aria-hidden="true">·</span>
                            <a href="mailto:{{ $lookup->email }}">{{ $lookup->email }}</a>
                        </p>
                        @if ($lookup->notes)
                            <p class="staff-booking__notes"><strong>Note:</strong> {{ $lookup->notes }}</p>
                        @endif
                    </div>

                    <div class="staff-booking__side">
                        <span class="pill {{ $lookup->isConfirmed() ? 'pill--ok' : '' }} {{ $lookup->isCancelled() ? 'pill--muted' : '' }}">
                            {{ ucfirst($lookup->status) }}
                        </span>
                        <div class="admin-row-actions">
                            @include('staff.partials.booking-actions', ['booking' => $lookup])
                        </div>
                    </div>
                </article>
            </section>
        @elseif ($lookupError)
            <p class="staff-lookup-error" role="alert">{{ $lookupError }}</p>
        @endif

        <nav class="admin-filters" aria-label="Filter reservations">
            <a class="admin-filters__link {{ $view === 'upcoming' ? 'is-active' : '' }}"
               href="{{ route('staff.bookings.index', ['view' => 'upcoming']) }}">Upcoming</a>
            <a class="admin-filters__link {{ $view === 'past' ? 'is-active' : '' }}"
               href="{{ route('staff.bookings.index', ['view' => 'past']) }}">Past</a>
            <a class="admin-filters__link {{ $view === 'all' ? 'is-active' : '' }}"
               href="{{ route('staff.bookings.index', ['view' => 'all']) }}">All</a>
        </nav>

        <div class="admin-panel">
            @if ($bookings->isEmpty())
                <p class="admin-empty">No reservations to show here yet. Bookings made on the public page will appear in this list.</p>
            @else
                <div class="table-responsive">
                    <table class="table admin-table admin-table--bookings align-middle">
                        <thead>
                            <tr>
                                <th scope="col">When</th>
                                <th scope="col">Code</th>
                                <th scope="col">Guest</th>
                                <th scope="col">Party</th>
                                <th scope="col">Notes</th>
                                <th scope="col">Status</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($bookings as $booking)
                                <tr>
                                    <td>
                                        <strong>{{ $booking->booking_date->format('D j M Y') }}</strong>
                                        <span class="admin-table__hint">{{ $booking->formattedTime() }}</span>
                                    </td>
                                    <td>
                                        @if ($booking->reference)
                                            <span class="booking-code">{{ $booking->referenceLabel() }}</span>
                                        @else
                                            <span class="admin-table__hint">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $booking->name }}
                                        <span class="admin-table__hint"><a href="mailto:{{ $booking->email }}">{{ $booking->email }}</a></span>
                                        <span class="admin-table__hint"><a href="tel:{{ $booking->phone }}">{{ $booking->phone }}</a></span>
                                    </td>
                                    <td>{{ $booking->party_size }}</td>
                                    <td>
                                        @if ($booking->notes)
                                            {{ $booking->notes }}
                                        @else
                                            <span class="admin-table__hint">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="pill {{ $booking->isConfirmed() ? 'pill--ok' : '' }} {{ $booking->isCancelled() ? 'pill--muted' : '' }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="admin-row-actions">
                                            @include('staff.partials.booking-actions')
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
