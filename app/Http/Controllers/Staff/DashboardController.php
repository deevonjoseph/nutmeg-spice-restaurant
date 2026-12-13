<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Message;
use Carbon\CarbonImmutable;
use Illuminate\View\View;

/**
 * The screen a colleague opens at the start of a shift.
 *
 * It answers the questions the floor actually asks: how many are we feeding
 * today, what is the next table, which requests still need an answer, and
 * which guest is standing at the door with a code.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $timezone = config('bookings.timezone', 'America/Grenada');
        $now = CarbonImmutable::now($timezone);
        $today = $now->toDateString();

        $todays = Booking::active()
            ->whereDate('booking_date', $today)
            ->orderBy('booking_time')
            ->get();

        // The next table still to arrive: the first booking today whose
        // seating has not already passed on the restaurant's clock.
        $nextArrival = $todays->first(
            fn (Booking $booking): bool => $booking->booking_time >= $now->format('H:i')
        );

        return view('staff.dashboard', [
            'today' => $now,
            'todays' => $todays,
            'nextArrival' => $nextArrival,
            'stats' => [
                'parties' => $todays->count(),
                'covers' => (int) $todays->sum('party_size'),
                'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
                'unreplied' => Message::where('is_replied', false)->count(),
            ],
        ]);
    }
}
