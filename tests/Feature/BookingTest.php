<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Table reservations: the one public form, its availability rules, the guard
 * against double-booking, and the admin book that manages it.
 */
class BookingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A predictable dining room: one window of two half-hour seatings every
     * day, ten seats at a time, so capacity and slot maths are easy to state.
     */
    private function room(): void
    {
        config()->set('bookings.timezone', 'America/Grenada');
        config()->set('bookings.services', array_fill(0, 7, [['18:00', '19:00']]));
        config()->set('bookings.slot_minutes', 30);
        config()->set('bookings.capacity', 10);
        config()->set('bookings.min_party', 1);
        config()->set('bookings.max_party', 12);
        config()->set('bookings.min_lead_days', 0);
        config()->set('bookings.max_lead_days', 60);
    }

    private function tomorrow(): string
    {
        return CarbonImmutable::now('America/Grenada')->addDay()->toDateString();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Karen Felix',
            'email' => 'karen@example.com',
            'phone' => '+1 (473) 440-1234',
            'booking_date' => $this->tomorrow(),
            'booking_time' => '18:00',
            'party_size' => 2,
            'notes' => null,
        ], $overrides);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    private function member(): User
    {
        return User::factory()->create(['role' => User::ROLE_MEMBER]);
    }

    public function test_the_booking_page_is_open_without_an_account(): void
    {
        $this->room();

        // The rest of the site still sits behind the login gate...
        $this->get('/')->assertRedirect('/login');

        // ...but reservations are deliberately the exception.
        $this->get('/book')
            ->assertOk()
            ->assertSee('Book a table')
            // The confirmation card is on the page, ready for js/app.js to open.
            ->assertSee('bookingConfirmed');
    }

    public function test_a_guest_can_reserve_a_table(): void
    {
        $this->room();
        $date = $this->tomorrow();

        $this->post('/book', $this->payload(['booking_date' => $date, 'party_size' => 4]))
            ->assertRedirect()
            ->assertSessionHas('status');

        $booking = Booking::firstWhere('email', 'karen@example.com');

        $this->assertNotNull($booking);
        $this->assertSame($date, $booking->booking_date->toDateString());
        $this->assertSame('18:00', $booking->booking_time);
        $this->assertSame(4, $booking->party_size);
        $this->assertSame(Booking::STATUS_PENDING, $booking->status);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $booking->reference);
    }

    public function test_the_ajax_booking_answers_with_the_confirmation_details(): void
    {
        $this->room();
        $date = $this->tomorrow();

        // The booking form is answered in the background for the confirmation
        // card, so the response carries both the sentence and its details.
        $response = $this->postJson('/book', $this->payload(['booking_date' => $date, 'party_size' => 4]))
            ->assertCreated()
            ->assertJsonStructure(['status', 'booking' => ['reference', 'reference_label', 'name', 'seats', 'time', 'date', 'party_size']])
            ->assertJsonPath('booking.name', 'Karen Felix')
            ->assertJsonPath('booking.seats', 'Table for 4')
            ->assertJsonPath('booking.party_size', 4)
            ->assertJsonPath('booking.time', '6:00 PM')
            ->assertJsonPath('booking.date', CarbonImmutable::parse($date)->format('D j M Y'));

        // The code is the guest's id at the door, so it must be a real,
        // read-aloud six-digit reference rather than the row id.
        $reference = $response->json('booking.reference');

        $this->assertMatchesRegularExpression('/^\d{6}$/', $reference);
        $this->assertSame(trim(chunk_split($reference, 3, ' ')), $response->json('booking.reference_label'));

        $this->assertDatabaseCount('bookings', 1);
        $this->assertSame($reference, Booking::firstOrFail()->reference);
    }

    public function test_every_booking_gets_a_unique_six_digit_code(): void
    {
        $first = Booking::factory()->create();
        $second = Booking::factory()->create();

        $this->assertMatchesRegularExpression('/^\d{6}$/', $first->reference);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $second->reference);
        $this->assertNotSame($first->reference, $second->reference);
        $this->assertSame(trim(chunk_split($first->reference, 3, ' ')), $first->referenceLabel());
    }

    public function test_the_plain_post_confirmation_carries_the_booking_code(): void
    {
        $this->room();

        // With scripting off the page reloads and the flash message is the
        // only place the guest ever sees the code, so it has to be in there.
        $this->post('/book', $this->payload())
            ->assertRedirect()
            ->assertSessionHas('status', function (string $status): bool {
                return str_contains($status, Booking::firstOrFail()->referenceLabel());
            });
    }

    public function test_the_admin_book_shows_the_booking_code(): void
    {
        $booking = Booking::factory()->create(['name' => 'Dwayne Charles']);

        $this->actingAs($this->admin())
            ->get('/admin/bookings')
            ->assertOk()
            ->assertSee('Dwayne Charles')
            ->assertSee($booking->referenceLabel());
    }

    public function test_the_booking_form_posts_the_party_size_with_the_slot(): void
    {
        $this->room();

        // A browser submits only the fields the form renders. The party size
        // used to live on the availability picker but was never carried into
        // the posted form, so every real reservation came back as "party size
        // is required" while the smoke test passed only because it added the
        // field by hand. The form must post it beside the date and the time.
        $this->get('/book?booking_date='.$this->tomorrow().'&party_size=4')
            ->assertOk()
            ->assertSee('type="hidden" name="booking_date"', false)
            ->assertSee('type="hidden" name="party_size" value="4"', false);
    }

    public function test_the_booking_form_ships_a_visible_hint_when_no_time_is_chosen(): void
    {
        $this->room();

        // The offered times are invisible radios and the form is novalidate,
        // so a submit with no time chosen used to do visibly nothing: the
        // guest saw the button "do nothing". The page now carries the element
        // js/app.js reveals, and the wording says what to do.
        $this->get('/book')
            ->assertOk()
            ->assertSee('data-booking-slot-error', false)
            ->assertSee('Please choose one of the times above', false);
    }

    public function test_availability_offers_only_times_that_can_seat_the_party(): void
    {
        $this->room();
        $date = $this->tomorrow();

        Booking::factory()->create([
            'booking_date' => $date,
            'booking_time' => '18:00',
            'party_size' => 8,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        // Two seats remain at 18:00, so a party of four cannot be seated
        // there; 18:30 is untouched and can still take all ten.
        $this->getJson('/book/availability?booking_date='.$date.'&party_size=4')
            ->assertOk()
            ->assertJsonCount(1, 'slots')
            ->assertJsonPath('slots.0.time', '18:30');
    }

    public function test_a_slot_cannot_be_overbooked(): void
    {
        $this->room();
        $date = $this->tomorrow();

        Booking::factory()->create([
            'booking_date' => $date,
            'booking_time' => '18:00',
            'party_size' => 8,
            'status' => Booking::STATUS_PENDING,
        ]);

        $this->post('/book', $this->payload([
            'booking_date' => $date,
            'booking_time' => '18:00',
            'party_size' => 4,
        ]))->assertSessionHasErrors('booking_time');

        // The last table was not sold twice.
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_cancelling_a_booking_frees_its_seats(): void
    {
        $this->room();
        $date = $this->tomorrow();

        $booking = Booking::factory()->create([
            'booking_date' => $date,
            'booking_time' => '18:00',
            'party_size' => 10,
            'status' => Booking::STATUS_PENDING,
        ]);

        // The room is full at 18:00, so only 18:30 is offered.
        $this->getJson('/book/availability?booking_date='.$date.'&party_size=10')
            ->assertJsonCount(1, 'slots');

        $booking->update(['status' => Booking::STATUS_CANCELLED]);

        // Cancelling releases the seats: both times are free again.
        $this->getJson('/book/availability?booking_date='.$date.'&party_size=10')
            ->assertJsonCount(2, 'slots');
    }

    public function test_a_time_we_do_not_serve_is_refused(): void
    {
        $this->room();

        $this->post('/book', $this->payload(['booking_time' => '23:00']))
            ->assertSessionHasErrors('booking_time');

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_required_fields_are_validated(): void
    {
        $this->room();

        $this->post('/book', [])
            ->assertSessionHasErrors(['name', 'email', 'phone', 'booking_date', 'booking_time', 'party_size']);

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_an_admin_can_manage_reservations(): void
    {
        $booking = Booking::factory()->create([
            'name' => 'Dwayne Charles',
            'status' => Booking::STATUS_PENDING,
        ]);

        $this->actingAs($this->admin())
            ->get('/admin/bookings')
            ->assertOk()
            ->assertSee('The reservation book')
            ->assertSee('Dwayne Charles');

        $this->actingAs($this->admin())
            ->post('/admin/bookings/'.$booking->id.'/status', ['status' => Booking::STATUS_CONFIRMED])
            ->assertRedirect();

        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);

        $this->actingAs($this->admin())
            ->delete('/admin/bookings/'.$booking->id)
            ->assertRedirect();

        $this->assertDatabaseCount('bookings', 0);
    }

    public function test_a_member_cannot_reach_the_reservation_book(): void
    {
        $this->actingAs($this->member())
            ->get('/admin/bookings')
            ->assertForbidden();
    }
}
