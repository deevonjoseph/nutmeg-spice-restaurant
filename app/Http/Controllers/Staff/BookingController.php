<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The reservation book as the floor uses it.
 *
 * A host can read the whole book by day, or type the six-digit code a guest
 * shows at the door and jump straight to that table. Confirming and
 * cancelling are the only writes; deleting a record belongs to the owner.
 */
class BookingController extends Controller
{
    /**
     * The reservation list, plus whatever the code search found.
     */
    public function index(Request $request): View
    {
        $code = preg_replace('/\D+/', '', (string) $request->query('code', ''));

        $lookup = null;
        $lookupError = null;

        if ($code !== '') {
            if (strlen($code) !== 6) {
                $lookupError = 'A booking code is six digits.';
            } else {
                $lookup = Booking::where('reference', $code)->first();

                if (! $lookup) {
                    $lookupError = 'No booking matches the code '.$code.'.';
                }
            }
        }

        $view = in_array($request->query('view'), ['upcoming', 'past', 'all'], true)
            ? $request->query('view')
            : 'upcoming';

        $query = Booking::query();
        $today = CarbonImmutable::now(config('bookings.timezone', 'America/Grenada'))->toDateString();

        if ($view === 'upcoming') {
            $query->whereDate('booking_date', '>=', $today)->upcomingFirst();
        } elseif ($view === 'past') {
            $query->whereDate('booking_date', '<', $today)
                ->orderByDesc('booking_date')
                ->orderByDesc('booking_time');
        } else {
            $query->orderByDesc('booking_date')->orderByDesc('booking_time');
        }

        return view('staff.bookings.index', [
            'view' => $view,
            'code' => $code,
            'lookup' => $lookup,
            'lookupError' => $lookupError,
            'bookings' => $query->paginate(15)->withQueryString(),
            'stats' => [
                'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
                'confirmed' => Booking::where('status', Booking::STATUS_CONFIRMED)->count(),
                'covers' => (int) Booking::active()->sum('party_size'),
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
}
