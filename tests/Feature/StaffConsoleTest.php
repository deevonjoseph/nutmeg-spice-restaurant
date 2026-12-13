<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The service board: who may open it, and what a shift can do there.
 *
 * The board is the front-of-house screen. A colleague signs in with a company
 * address and lands here instead of the public site; a diner who types the
 * address by hand is turned away; and the owner keeps the dashboard while
 * still being able to help on the floor.
 */
class StaffConsoleTest extends TestCase
{
    use RefreshDatabase;

    private function staff(): User
    {
        return User::factory()->create(['role' => User::ROLE_STAFF]);
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => User::ROLE_ADMIN]);
    }

    private function member(): User
    {
        return User::factory()->create(['role' => User::ROLE_MEMBER]);
    }

    public function test_a_guest_is_sent_to_the_login_page(): void
    {
        $this->get('/staff')->assertRedirect('/login');
        $this->get('/staff/bookings')->assertRedirect('/login');
        $this->get('/staff/menu')->assertRedirect('/login');
        $this->get('/staff/messages')->assertRedirect('/login');
    }

    public function test_a_member_is_refused(): void
    {
        $this->actingAs($this->member())->get('/staff')->assertForbidden();
        $this->actingAs($this->member())->get('/staff/bookings')->assertForbidden();
        $this->actingAs($this->member())->get('/staff/menu')->assertForbidden();
        $this->actingAs($this->member())->get('/staff/messages')->assertForbidden();
    }

    public function test_a_staff_account_sees_the_service_board(): void
    {
        $booking = Booking::factory()->create([
            'name' => 'Dwayne Charles',
            'booking_date' => now(config('bookings.timezone'))->toDateString(),
        ]);

        $this->actingAs($this->staff())
            ->get('/staff')
            ->assertOk()
            ->assertSee('Today at Nutmeg & Spice')
            ->assertSee('Dwayne Charles')
            ->assertSee($booking->referenceLabel());
    }

    public function test_the_owner_may_also_open_the_service_board(): void
    {
        $this->actingAs($this->admin())
            ->get('/staff')
            ->assertOk()
            ->assertSee('Today at Nutmeg & Spice');
    }

    public function test_the_board_finds_a_table_by_its_code(): void
    {
        $booking = Booking::factory()->create(['name' => 'Marcia Baptiste']);

        $this->actingAs($this->staff())
            ->get('/staff/bookings?code='.$booking->reference)
            ->assertOk()
            ->assertSee('Found a table')
            ->assertSee('Marcia Baptiste');
    }

    public function test_an_unknown_code_is_reported_clearly(): void
    {
        Booking::factory()->create();

        $this->actingAs($this->staff())
            ->get('/staff/bookings?code=000000')
            ->assertOk()
            ->assertSee('No booking matches the code 000000.');
    }

    public function test_a_staff_account_can_confirm_and_cancel_a_booking(): void
    {
        $booking = Booking::factory()->create(['status' => Booking::STATUS_PENDING]);

        $this->actingAs($this->staff())
            ->post("/staff/bookings/{$booking->id}/status", ['status' => Booking::STATUS_CONFIRMED])
            ->assertRedirect();

        $this->assertSame(Booking::STATUS_CONFIRMED, $booking->fresh()->status);

        $this->actingAs($this->staff())
            ->post("/staff/bookings/{$booking->id}/status", ['status' => Booking::STATUS_CANCELLED])
            ->assertRedirect();

        $this->assertSame(Booking::STATUS_CANCELLED, $booking->fresh()->status);
    }

    public function test_an_invalid_status_is_refused(): void
    {
        $booking = Booking::factory()->create(['status' => Booking::STATUS_PENDING]);

        $this->actingAs($this->staff())
            ->post("/staff/bookings/{$booking->id}/status", ['status' => 'eaten'])
            ->assertSessionHasErrors('status');

        $this->assertSame(Booking::STATUS_PENDING, $booking->fresh()->status);
    }

    public function test_the_86_board_takes_a_dish_off_the_public_menu(): void
    {
        $category = Category::factory()->create();
        $item = MenuItem::factory()->create([
            'category_id' => $category->id,
            'name' => 'Calypso Fish',
            'is_available' => true,
        ]);

        $this->actingAs($this->staff())
            ->get('/staff/menu')
            ->assertOk()
            ->assertSee('The 86 board')
            ->assertSee('Calypso Fish');

        $this->actingAs($this->staff())
            ->post("/staff/menu/{$item->id}/availability")
            ->assertRedirect();

        $this->assertFalse($item->fresh()->is_available);

        // The public menu reads the same flag, so the dish is no longer listed.
        // (Check the rendered list, not the whole page: the console's own flash
        // note still names the dish.)
        $this->actingAs($this->member())
            ->get('/menu')
            ->assertOk()
            ->assertSee('Showing all 0 dishes.');

        // Pressing again puts it back.
        $this->actingAs($this->staff())
            ->post("/staff/menu/{$item->id}/availability")
            ->assertRedirect();

        $this->assertTrue($item->fresh()->is_available);
    }

    public function test_a_staff_account_can_flag_a_message_read_and_replied(): void
    {
        $message = Message::factory()->create([
            'is_read' => false,
            'is_replied' => false,
        ]);

        $this->actingAs($this->staff())
            ->post("/staff/messages/{$message->id}/read")
            ->assertRedirect();

        $this->assertTrue($message->fresh()->is_read);

        $this->actingAs($this->staff())
            ->post("/staff/messages/{$message->id}/replied")
            ->assertRedirect();

        $this->assertTrue($message->fresh()->is_replied);
    }

    public function test_a_company_address_registers_as_staff(): void
    {
        config()->set('staff.domain', 'nutmegspice.gd');

        $this->post('/register', [
            'name' => 'Host Marcia',
            'email' => 'marcia@nutmegspice.gd',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/staff');

        $user = User::firstWhere('email', 'marcia@nutmegspice.gd');

        $this->assertNotNull($user);
        $this->assertSame(User::ROLE_STAFF, $user->role);
        $this->assertTrue($user->isStaff());
    }

    public function test_an_outside_address_registers_as_a_member(): void
    {
        config()->set('staff.domain', 'nutmegspice.gd');

        $this->post('/register', [
            'name' => 'Guest Diner',
            'email' => 'guest@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/');

        $this->assertSame(User::ROLE_MEMBER, User::firstWhere('email', 'guest@example.com')->role);
    }

    public function test_a_staff_sign_in_lands_on_the_service_board(): void
    {
        $user = User::factory()->create([
            'email' => 'shift@nutmegspice.gd',
            'password' => 'password123',
            'role' => User::ROLE_STAFF,
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertRedirect('/staff');
    }

    public function test_the_role_for_an_address_follows_the_configured_domain(): void
    {
        config()->set('staff.domain', 'nutmegspice.gd');

        $this->assertSame(User::ROLE_STAFF, User::roleForEmail('chef@nutmegspice.gd'));
        $this->assertSame(User::ROLE_STAFF, User::roleForEmail('Chef@NutmegSpice.GD'));
        $this->assertSame(User::ROLE_MEMBER, User::roleForEmail('chef@notnutmegspice.gd'));
        $this->assertSame(User::ROLE_MEMBER, User::roleForEmail('guest@example.com'));

        // A blank domain disables the rule rather than matching every address.
        config()->set('staff.domain', '');
        $this->assertSame(User::ROLE_MEMBER, User::roleForEmail('chef@nutmegspice.gd'));
    }
}
