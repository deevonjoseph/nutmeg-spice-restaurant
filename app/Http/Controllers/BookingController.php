<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingCalendar;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Table reservations.
 *
 * This is the one part of the site a visitor can use without signing in: a
 * guest who wants a table should not have to make an account first. The page
 * offers only the times that can actually seat the party, and the same check
 * is repeated on submit inside a transaction, so a slot cannot be oversold by
 * two people booking at the same moment.
 */
class BookingController extends Controller
{
    public function __construct(private readonly BookingCalendar $calendar) {}

    /**
     * Show the booking page.
     *
     * The date and party size can arrive on the query string, which is how the
     * no-JavaScript "check availability" button re-renders the slots.
     */
    public function create(Request $request): View
    {
        // The date and the party size arrive on the query string from the
        // no-JavaScript "check times" button, and from the old input when the
        // form has just come back carrying a validation error.
        $date = $this->safeDate($request->query('booking_date', old('booking_date')));
        $partySize = $this->safeParty($request->query('party_size', old('party_size')));

        return view('pages.book', [
            'date' => $date,
            'partySize' => $partySize,
            'slots' => $this->calendar->availableSlots($date, $partySize),
            'selectedTime' => old('booking_time'),
            'minDate' => $this->calendar->minDate()->toDateString(),
            'maxDate' => $this->calendar->maxDate()->toDateString(),
            'minParty' => (int) config('bookings.min_party', 1),
            'maxParty' => (int) config('bookings.max_party', 12),
            'week' => $this->calendar->weekSummary(),
            'capacity' => (int) config('bookings.capacity', 30),
            // Prefill the guest's own details when they happen to be signed in.
            'name' => old('name', auth()->user()?->name ?? ''),
            'email' => old('email', auth()->user()?->email ?? ''),
        ]);
    }

    /**
     * The seats left at each time on a date, as JSON for the booking form.
     *
     * js/app.js asks this whenever the date or the party size changes, so the
     * time list always reflects the room as it is right now.
     */
    public function availability(Request $request): JsonResponse
    {
        $data = $request->validate([
            'booking_date' => ['required', 'date_format:Y-m-d'],
            'party_size' => [
                'required', 'integer',
                'min:'.config('bookings.min_party', 1),
                'max:'.config('bookings.max_party', 12),
            ],
        ]);

        if (! $this->calendar->isWithinWindow($data['booking_date'])) {
            return response()->json([
                'slots' => [],
                'message' => 'We take bookings up to '
                    .$this->calendar->maxDate()->format('j M Y').'. Please choose a nearer date.',
            ]);
        }

        $slots = $this->calendar->availableSlots($data['booking_date'], (int) $data['party_size']);

        return response()->json([
            'slots' => $slots,
            'message' => $slots === []
                ? 'No tables are free for that party on that day. Try another date, or a smaller party.'
                : null,
        ]);
    }

    /**
     * Validate the request and reserve the table.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'min:7', 'max:40'],
            'booking_date' => ['required', 'date_format:Y-m-d'],
            'booking_time' => ['required', 'date_format:H:i'],
            'party_size' => [
                'required', 'integer',
                'min:'.config('bookings.min_party', 1),
                'max:'.config('bookings.max_party', 12),
            ],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'phone.required' => 'Please leave a number in case we need to reach you.',
            'booking_time.required' => 'Please choose one of the offered times.',
            'booking_time.date_format' => 'Please choose one of the offered times.',
        ]);

        if (! $this->calendar->isWithinWindow($data['booking_date'])) {
            throw ValidationException::withMessages([
                'booking_date' => 'Please choose a date inside our booking window.',
            ]);
        }

        // Reserve the seats atomically. The rows for this slot are locked, the
        // seats already taken are counted again under that lock, and only then
        // is the booking written — so two guests racing for the last table
        // cannot both be told yes.
        $booking = DB::transaction(function () use ($data): Booking {
            if (! in_array($data['booking_time'], $this->calendar->timeSlots($data['booking_date']), true)) {
                throw ValidationException::withMessages([
                    'booking_time' => 'That time is not one of the seatings we offer. Please pick another.',
                ]);
            }

            $taken = Booking::query()
                ->whereDate('booking_date', $data['booking_date'])
                ->where('booking_time', $data['booking_time'])
                ->where('status', '!=', Booking::STATUS_CANCELLED)
                ->lockForUpdate()
                ->sum('party_size');

            $capacity = (int) config('bookings.capacity', 30);

            if (($taken + $data['party_size']) > $capacity) {
                throw ValidationException::withMessages([
                    'booking_time' => 'That table was just taken. Please choose another time.',
                ]);
            }

            return Booking::create($data + ['status' => Booking::STATUS_PENDING]);
        });

        $summary = 'Thank you, '.$booking->name.'. '.$booking->seatsLabel()
            .' is requested for '.$booking->formattedTime().' on '
            .$booking->booking_date->format('D j M').'. Your booking code is '
            .$booking->referenceLabel().' — show it when you arrive.';

        // The booking form is answered in the background when scripting is on,
        // so the guest sees the confirmation card without the page moving. The
        // details travel beside the sentence so the card can lay them out.
        if ($request->expectsJson()) {
            return response()->json([
                'status' => $summary,
                'booking' => [
                    'reference' => $booking->reference,
                    'reference_label' => $booking->referenceLabel(),
                    'name' => $booking->name,
                    'seats' => $booking->seatsLabel(),
                    'time' => $booking->formattedTime(),
                    'date' => $booking->booking_date->format('D j M Y'),
                    'party_size' => $booking->party_size,
                ],
            ], 201);
        }

        return redirect()
            ->route('book.create', [
                'booking_date' => $booking->booking_date->toDateString(),
                'party_size' => $booking->party_size,
            ])
            ->with('status', $summary);
    }

    /**
     * A date the page can actually show: the requested one when it is inside
     * the window, otherwise the next day the kitchen is open.
     */
    private function safeDate(mixed $value): string
    {
        if (is_string($value) && $this->calendar->isWithinWindow($value)) {
            return $value;
        }

        return $this->calendar->nextOpenDate()->toDateString();
    }

    /**
     * A party size inside the accepted range, defaulting to two.
     */
    private function safeParty(mixed $value): int
    {
        $party = (int) $value;
        $min = (int) config('bookings.min_party', 1);
        $max = (int) config('bookings.max_party', 12);

        return ($party >= $min && $party <= $max) ? $party : 2;
    }
}
