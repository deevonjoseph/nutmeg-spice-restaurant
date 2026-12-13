@if ($booking->isCancelled())
    <form method="POST" action="{{ route('staff.bookings.status', $booking) }}">
        @csrf
        <input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_PENDING }}">
        <button class="btn btn-outline-dark btn-sm" type="submit">Reopen</button>
    </form>
@elseif ($booking->isConfirmed())
    <form method="POST" action="{{ route('staff.bookings.status', $booking) }}">
        @csrf
        <input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_CANCELLED }}">
        <button class="btn btn-outline-dark btn-sm" type="submit">Cancel</button>
    </form>
@else
    <form method="POST" action="{{ route('staff.bookings.status', $booking) }}">
        @csrf
        <input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_CONFIRMED }}">
        <button class="btn btn-spice btn-sm" type="submit">Confirm</button>
    </form>
    <form method="POST" action="{{ route('staff.bookings.status', $booking) }}">
        @csrf
        <input type="hidden" name="status" value="{{ \App\Models\Booking::STATUS_CANCELLED }}">
        <button class="btn btn-outline-dark btn-sm" type="submit">Cancel</button>
    </form>
@endif