{{--
    One reservation as the diner sees it: the date and time, the party size,
    the state it is in, and — most importantly — the code to show at the door.
    Shared by the "Coming up" and "Earlier visits" lists.
--}}
@php($cancelled = $booking->isCancelled())
<article class="my-booking card {{ $cancelled ? 'my-booking--cancelled' : '' }}">
    <div class="card-body">
        <div class="my-booking__head">
            <div class="my-booking__when">
                <p class="my-booking__date">
                    {{ $booking->booking_date->format('D j M Y') }}
                    <span class="my-booking__time">{{ $booking->formattedTime() }}</span>
                </p>
                <p class="my-booking__seats">{{ $booking->seatsLabel() }}</p>
            </div>

            <span class="pill {{ $booking->isConfirmed() ? 'pill--ok' : '' }} {{ $cancelled ? 'pill--muted' : '' }}">
                @if ($booking->isConfirmed())
                    Confirmed
                @elseif ($cancelled)
                    Cancelled
                @else
                    Awaiting confirmation
                @endif
            </span>
        </div>

        <div class="my-booking__code">
            <span class="my-booking__code-label">Your code</span>
            @if ($booking->reference)
                <span class="booking-code">{{ $booking->referenceLabel() }}</span>
            @else
                <span class="my-booking__code-missing">Being issued</span>
            @endif
        </div>

        @if ($booking->notes)
            <p class="my-booking__notes"><strong>Your note:</strong> {{ $booking->notes }}</p>
        @endif

        @if ($cancelled)
            <p class="my-booking__note">This table was called off, so the seats were released. Book again any time for a new table and code.</p>
        @elseif (! $booking->isConfirmed())
            <p class="my-booking__note">We confirm every table by hand. Show the code above at the door once it is confirmed.</p>
        @endif
    </div>
</article>
