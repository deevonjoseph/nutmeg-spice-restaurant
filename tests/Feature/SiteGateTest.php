<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The login gate: who may enter the site, and how.
 */
class SiteGateTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_is_sent_to_the_login_page(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/menu')->assertRedirect('/login');
        $this->get('/contact')->assertRedirect('/login');
    }

    public function test_the_login_page_renders(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Sign in')
            ->assertSee('Create an account');
    }

    public function test_every_page_carries_the_light_dark_switch(): void
    {
        // The switch lives in the shared layout, so it is on the pages a guest
        // can reach. The document starts light, and the head script is what
        // turns a remembered dark choice back on before the first paint.
        $this->get('/login')
            ->assertOk()
            ->assertSee('data-bs-theme="light"', false)
            ->assertSee('data-theme-toggle', false)
            ->assertSee("localStorage.getItem('theme')", false);
    }

    public function test_the_login_page_carries_the_registration_form(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('name="password_confirmation"', false);
    }

    public function test_the_registration_url_shows_the_shared_screen(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Create an account')
            ->assertSee('Sign in');
    }

    public function test_a_member_can_sign_in(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'member@example.com',
            'password' => 'password123',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user);
    }

    public function test_a_wrong_password_is_refused(): void
    {
        User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'member@example.com',
            'password' => 'not-the-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_booking_traffic_does_not_spend_the_sign_in_allowance(): void
    {
        // Six checks of the booking calendar sit well inside that route's own
        // thirty-a-minute allowance. While the routes shared one counter per
        // visitor those six counted against sign-in too — whose allowance is
        // five — and the login form below would have answered 429 instead of
        // refusing the password, locking a prospective admin out of the site.
        $date = now()->addDays(2)->toDateString();

        for ($i = 0; $i < 6; $i++) {
            $this->getJson("/book/availability?booking_date={$date}&party_size=2")
                ->assertOk();
        }

        $this->post('/login', [
            'email' => 'member@example.com',
            'password' => 'not-the-password',
        ])->assertSessionHasErrors('email');
    }

    public function test_a_failed_sign_in_marks_only_the_sign_in_form(): void
    {
        User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'password123',
        ]);

        $this->post('/login', [
            'email' => 'member@example.com',
            'password' => 'not-the-password',
        ]);

        $this->get('/login')
            ->assertSee('id="signin_emailError"', false)
            ->assertDontSee('id="register_emailError"', false);
    }

    public function test_a_failed_registration_marks_only_the_create_form(): void
    {
        $this->post('/register', [
            '_form' => 'register',
            'name' => 'New Diner',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $this->get('/register')
            ->assertSee('id="register_passwordError"', false)
            ->assertDontSee('id="signin_passwordError"', false);
    }

    public function test_registration_creates_a_member_and_signs_them_in(): void
    {
        $this->post('/register', [
            'name' => 'New Diner',
            'email' => 'new@example.com',
            'password' => 'island2026',
            'password_confirmation' => 'island2026',
        ])->assertRedirect('/');

        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'new@example.com',
            'role' => User::ROLE_MEMBER,
        ]);
    }

    public function test_a_weak_password_is_refused(): void
    {
        $this->post('/register', [
            'name' => 'New Diner',
            'email' => 'new@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertSessionHasErrors('password');

        $this->assertGuest();
    }

    public function test_signing_out_ends_the_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
    }
}
