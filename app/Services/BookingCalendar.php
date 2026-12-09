<?php

namespace App\Services;

use App\Models\Booking;
use Carbon\CarbonImmutable;

/**
 * The dining room's calendar.
 *
 * This class answers one question well: which seating times on a given day
 * can still take a party of a given size. Every rule comes from
 * config/bookings.php, so the booking form, the JSON availability endpoint
 * and the admin all work from the same numbers.
 */
class BookingCalendar
{
    /**
     * The restaurant's own time zone.
     */
    public function timezone(): string
    {
        return config('bookings.timezone', 'America/Grenada');
    }

    /**
     * Midnight today, in the restaurant's time zone.
     */
    public function today(): CarbonImmutable
    {
        return CarbonImmutable::now($this->timezone())->startOfDay();
    }

    /**
     * The earliest date the calendar accepts.
     */
    public function minDate(): CarbonImmutable
    {
        return $this->today()->addDays((int) config('bookings.min_lead_days', 0));
    }

    /**
     * The furthest date the calendar accepts.
     */
    public function maxDate(): CarbonImmutable
    {
        return $this->today()->addDays((int) config('bookings.max_lead_days', 60));
    }

    /**
     * Is this 'Y-m-d' date inside the bookable window?
     */
    public function isWithinWindow(string $date): bool
    {
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return false;
        }

        $day = CarbonImmutable::parse($date, $this->timezone())->startOfDay();

        return $day->betweenIncluded($this->minDate(), $this->maxDate());
    }

    /**
     * Every seating time offered on a date, as 'HH:MM' strings, ignoring how
     * full the room is. A closed day or a date outside the window is empty.
     *
     * @return array<int, string>
     */
    public function timeSlots(string $date): array
    {
        if (! $this->isWithinWindow($date)) {
            return [];
        }

        $day = CarbonImmutable::parse($date, $this->timezone());
        $services = config('bookings.services.'.$day->dayOfWeek, []);
        $step = (int) config('bookings.slot_minutes', 30);

        $slots = [];

        foreach ($services as [$open, $close]) {
            $cursor = CarbonImmutable::parse($date.' '.$open, $this->timezone());
            $last = CarbonImmutable::parse($date.' '.$close, $this->timezone())->subMinutes($step);

            while ($cursor <= $last) {
                $slots[] = $cursor->format('H:i');
                $cursor = $cursor->addMinutes($step);
            }
        }

        sort($slots);

        return array_values(array_unique($slots));
    }

    /**
     * How many seats are already taken at a date and time. A cancelled booking
     * does not count, which is exactly what makes cancelling useful.
     */
    public function seatsTaken(string $date, string $time): int
    {
        return (int) Booking::query()
            ->whereDate('booking_date', $date)
            ->where('booking_time', $time)
            ->where('status', '!=', Booking::STATUS_CANCELLED)
            ->sum('party_size');
    }

    /**
     * Seats still free at a date and time.
     */
    public function seatsLeft(string $date, string $time): int
    {
        return max(0, (int) config('bookings.capacity', 30) - $this->seatsTaken($date, $time));
    }

    /**
     * Every slot on a date that can still seat the requested party, with the
     * seats left beside it so the page can show them.
     *
     * @return array<int, array{time: string, label: string, seats_left: int}>
     */
    public function availableSlots(string $date, int $partySize): array
    {
        if ($partySize < (int) config('bookings.min_party', 1)) {
            return [];
        }

        $available = [];

        foreach ($this->timeSlots($date) as $time) {
            $seatsLeft = $this->seatsLeft($date, $time);

            if ($seatsLeft >= $partySize) {
                $available[] = [
                    'time' => $time,
                    'label' => $this->label($time),
                    'seats_left' => $seatsLeft,
                ];
            }
        }

        return $available;
    }

    /**
     * Can this exact slot seat this party right now?
     */
    public function canSeat(string $date, string $time, int $partySize): bool
    {
        if ($partySize < 1 || ! in_array($time, $this->timeSlots($date), true)) {
            return false;
        }

        return $this->seatsLeft($date, $time) >= $partySize;
    }

    /**
     * The first date on or after today that has at least one seating time.
     */
    public function nextOpenDate(): CarbonImmutable
    {
        $day = $this->minDate();
        $limit = $this->maxDate();

        while ($day <= $limit) {
            if ($this->timeSlots($day->toDateString()) !== []) {
                return $day;
            }

            $day = $day->addDay();
        }

        return $this->minDate();
    }

    /**
     * The week's opening windows as a person reads them, for the booking
     * page's sidebar. Monday first, Sunday last, matching the printed hours.
     *
     * @return array<int, array{day: string, hours: string}>
     */
    public function weekSummary(): array
    {
        $names = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        $summary = [];

        foreach ([1, 2, 3, 4, 5, 6, 0] as $dayOfWeek) {
            $windows = config('bookings.services.'.$dayOfWeek, []);
            $hours = [];

            foreach ($windows as [$open, $close]) {
                $hours[] = $this->label($open).' – '.$this->label($close);
            }

            $summary[] = [
                'day' => $names[$dayOfWeek],
                'hours' => $hours === [] ? 'Closed' : implode(', ', $hours),
            ];
        }

        return $summary;
    }

    /**
     * A 'HH:MM' slot as a person reads it, for example "7:30 PM".
     */
    public function label(string $time): string
    {
        return CarbonImmutable::parse('1970-01-01 '.$time, $this->timezone())->format('g:i A');
    }
}
