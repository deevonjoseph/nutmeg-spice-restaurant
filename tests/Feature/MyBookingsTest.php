<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The reservations a signed-in diner can see for themselves.
 *
 * Bookings are made without an account, so the only thread tying a booking to
 * a person is the address on it. These tests hold that line: a member sees the
 * tables booked under their own address and nothing else.
 */
class MyBookingsTest extends TestCase
{
    use RefreshDatabase;

    private function member(string $email = 'diner@example.com'): User
    {
        return User::factory()->create([
            'email' => $email,
            'role' => User::ROLE_MEMBER,
        ]);
    }

    public function test_a_guest_is_asked_to_sign_in(): void
    {
        $this->get('/my-bookings')->assertRedirect('/login');
    }

    public function test_a_member_sees_a_reservation_made_with_their_address(): void
    {
        $member = $this->member();

        $booking = Booking::factory()->create([
            'name' => 'Diner Person',
            'email' => $member->email,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        $this->actingAs($member)
            ->get('/my-bookings')
            ->assertOk()
            ->assertSee('My bookings')
            ->assertSee($booking->referenceLabel(), false)
            ->assertSee('Confirmed');
    }

    public function test_a_member_does_not_see_a_reservation_made_with_another_address(): void
    {
        $member = $this->member('diner@example.com');

        Booking::factory()->create(['email' => 'someone-else@example.com']);
        $mine = Booking::factory()->create(['email' => $member->email]);

        $response = $this->actingAs($member)->get('/my-bookings')->assertOk();

        $response->assertSee($mine->referenceLabel(), false);
        $response->assertDontSee('someone-else@example.com');
    }

    public function test_the_address_match_ignores_letter_case(): void
    {
        // A guest can type their address with capitals on the booking form and
        // still sign in with the lower-case spelling, or the reverse.
        $member = $this->member('Diner@Example.com');

        $booking = Booking::factory()->create(['email' => 'diner@example.com']);

        $this->actingAs($member)
            ->get('/my-bookings')
            ->assertOk()
            ->assertSee($booking->referenceLabel(), false);
    }

    public function test_a_member_with_no_reservations_is_invited_to_book(): void
    {
        $this->actingAs($this->member())
            ->get('/my-bookings')
            ->assertOk()
            ->assertSee('No tables booked yet');
    }
}
