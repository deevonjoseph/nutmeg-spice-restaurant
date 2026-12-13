<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The reservations a signed-in diner made for themselves.
 *
 * A booking is made on the public page, which deliberately does not ask a
 * guest to sign in, and a booking records only the name and address typed into
 * that form. So a member's own list is found the same way the person would be
 * recognised at the door: by the address they signed in with. Matching on the
 * address keeps the public form open to anyone and still shows a signed-in
 * diner the tables that are held under their name.
 */
class MyBookingController extends Controller
{
    /**
     * Every booking held under the signed-in member's email address.
     */
    public function index(Request $request): View
    {
        $email = (string) $request->user()->email;

        $today = CarbonImmutable::now(config('bookings.timezone', 'America/Grenada'))
            ->toDateString();

        // The addresses a guest types and the one they register with can differ
        // in case, so the comparison ignores it. Bookings are read once and
        // split by date, which keeps the two lists in step with each other.
        $mine = Booking::query()
            ->whereRaw('lower(email) = ?', [strtolower($email)])
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->get();

        $upcoming = $mine
            ->filter(fn (Booking $booking): bool => $booking->booking_date->toDateString() >= $today)
            ->values();

        // Past visits read best most-recent-first, which is the reverse of the
        // order the two lists share.
        $past = $mine
            ->reject(fn (Booking $booking): bool => $booking->booking_date->toDateString() >= $today)
            ->reverse()
            ->values();

        return view('pages.my-bookings', [
            'email' => $email,
            'upcoming' => $upcoming,
            'past' => $past,
        ]);
    }
}
