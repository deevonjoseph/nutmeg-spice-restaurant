<?php

namespace Database\Factories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * The date and time are picked from the same table the booking page uses,
     * so a factory booking could plausibly have been made by a guest.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->numerify('+1 (473) ###-####'),
            'booking_date' => now()->addDays(fake()->numberBetween(1, 30))->toDateString(),
            'booking_time' => fake()->randomElement(['12:00', '12:30', '13:00', '18:00', '18:30', '19:00', '19:30', '20:00']),
            'party_size' => fake()->numberBetween(1, 8),
            'notes' => fake()->boolean(30) ? fake()->sentence() : null,
            'status' => Booking::STATUS_PENDING,
        ];
    }

    /**
     * A booking the kitchen has already accepted.
     */
    public function confirmed(): static
    {
        return $this->state(['status' => Booking::STATUS_CONFIRMED]);
    }

    /**
     * A booking that has been called off, which frees its seats again.
     */
    public function cancelled(): static
    {
        return $this->state(['status' => Booking::STATUS_CANCELLED]);
    }
}
