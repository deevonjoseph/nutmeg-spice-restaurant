<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Database\Factories\BookingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A table reservation.
 *
 * The three statuses are kept in the database as short strings. A cancelled
 * booking is never deleted automatically: the owner can still see that a
 * table was once asked for, and cancelling releases the seats for that slot.
 */
#[Fillable(['name', 'email', 'phone', 'booking_date', 'booking_time', 'party_size', 'notes', 'status'])]
class Booking extends Model
{
    /** @use HasFactory<BookingFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_CANCELLED = 'cancelled';

    /**
     * Get the attributes that should be cast.
     *
     * booking_date comes back as a real date object so the views can format
     * it; booking_time stays a plain `HH:MM` string, which is all the form and
     * the availability check ever need.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'party_size' => 'integer',
        ];
    }

    /**
     * Bookings are shown in the order they will happen.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeUpcomingFirst($query): Builder
    {
        return $query->orderBy('booking_date')->orderBy('booking_time');
    }

    /**
     * A booking that still holds its seats: everything but a cancellation.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive($query): Builder
    {
        return $query->where('status', '!=', self::STATUS_CANCELLED);
    }

    /**
     * The time as a person reads it, for example "7:30 PM".
     */
    public function formattedTime(): string
    {
        return CarbonImmutable::parse('1970-01-01 '.$this->booking_time)->format('g:i A');
    }

    /**
     * "Table for four" reads better than "party_size: 4" in a confirmation.
     */
    public function seatsLabel(): string
    {
        return 'Table for '.$this->party_size;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function isConfirmed(): bool
    {
        return $this->status === self::STATUS_CONFIRMED;
    }
}
