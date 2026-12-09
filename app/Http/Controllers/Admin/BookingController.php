<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The reservations book.
 *
 * Same shape as the inbox: a list the owner reads top to bottom. A booking
 * arrives pending, is confirmed once the table is held, and can be cancelled
 * or deleted. Cancelling is the useful one — it puts the seats back into the
 * availability the public page sees, without losing the record of the request.
 */
class BookingController extends Controller
{
    /**
     * The reservation list, filtered by how far ahead it looks.
     */
    public function index(Request $request): View
    {
        $view = in_array($request->query('view'), ['upcoming', 'past', 'all'], true)
            ? $request->query('view')
            : 'upcoming';

        $query = Booking::query();

        if ($view === 'upcoming') {
            // Today and later, soonest first: the shift the host is working.
            $query->whereDate('booking_date', '>=', CarbonImmutable::now(
                config('bookings.timezone', 'America/Grenada')
            )->toDateString())
                ->upcomingFirst();
        } elseif ($view === 'past') {
            // Everything before today, most recent first.
            $query->whereDate('booking_date', '<', CarbonImmutable::now(
                config('bookings.timezone', 'America/Grenada')
            )->toDateString())
                ->orderByDesc('booking_date')
                ->orderByDesc('booking_time');
        } else {
            $query->orderByDesc('booking_date')->orderByDesc('booking_time');
        }

        return view('admin.bookings.index', [
            'view' => $view,
            'bookings' => $query->paginate(15)->withQueryString(),
            'stats' => [
                'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
                'confirmed' => Booking::where('status', Booking::STATUS_CONFIRMED)->count(),
                'covers' => Booking::active()->sum('party_size'),
            ],
        ]);
    }

    /**
     * Move a booking between pending, confirmed and cancelled.
     */
    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', [
                Booking::STATUS_PENDING,
                Booking::STATUS_CONFIRMED,
                Booking::STATUS_CANCELLED,
            ])],
        ]);

        $booking->update(['status' => $data['status']]);

        $verb = match ($data['status']) {
            Booking::STATUS_CONFIRMED => 'confirmed',
            Booking::STATUS_CANCELLED => 'cancelled',
            default => 'returned to pending',
        };

        return back()->with('status', 'Booking for '.$booking->name.' '.$verb.'.');
    }

    /**
     * Delete a booking for good.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $name = $booking->name;
        $booking->delete();

        return back()->with('status', 'Booking for '.$name.' deleted.');
    }
}
