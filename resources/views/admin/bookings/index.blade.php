@extends('layouts.app', ['title' => 'Reservations'])

@section('content')
<section class="admin">
    <div class="container">
        <header class="admin-head">
            <p class="eyebrow">Manage</p>
            <h1>The reservation book</h1>
            <p class="admin-head__text">
                Every table request from the public booking page lands here.
                Confirming holds the table; cancelling puts its seats straight back
                into the times guests can choose.
            </p>
        </header>

        @include('admin.partials.nav')

        <div class="admin-stats">
            <article class="admin-stat {{ $stats['pending'] > 0 ? 'admin-stat--attention' : '' }}">
                <span class="admin-stat__label">Awaiting a reply</span>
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

        <nav class="admin-filters" aria-label="Filter reservations">
            <a class="admin-filters__link {{ $view === 'upcoming' ? 'is-active' : '' }}"
               href="{{ route('admin.bookings.index', ['view' => 'upcoming']) }}">Upcoming</a>
            <a class="admin-filters__link {{ $view === 'past' ? 'is-active' : '' }}"
               href="{{ route('admin.bookings.index', ['view' => 'past']) }}">Past</a>
            <a class="admin-filters__link {{ $view === 'all' ? 'is-active' : '' }}"
               href="{{ route('admin.bookings.index', ['view' => 'all']) }}">All</a>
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
                                            @if ($booking->isCancelled())
                                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                                    @csrf
                                                    <input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_PENDING }}">
                                                    <button class="btn btn-outline-dark btn-sm" type="submit">Reopen</button>
                                                </form>
                                            @elseif ($booking->isConfirmed())
                                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                                    @csrf
                                                    <input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_CANCELLED }}">
                                                    <button class="btn btn-outline-dark btn-sm" type="submit">Cancel</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                                    @csrf
                                                    <input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_CONFIRMED }}">
                                                    <button class="btn btn-spice btn-sm" type="submit">Confirm</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                                    @csrf
                                                    <input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_CANCELLED }}">
                                                    <button class="btn btn-outline-dark btn-sm" type="submit">Cancel</button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}"
                                                  data-confirm="Delete the booking for {{ $booking->name }}? This cannot be undone.">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                                            </form>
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
