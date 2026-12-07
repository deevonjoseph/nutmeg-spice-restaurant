<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The contact form: what it accepts, what it refuses, and how it replies.
 */
class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private function diner(): User
    {
        return User::factory()->create();
    }

    public function test_a_message_is_stored_in_the_database(): void
    {
        $this->actingAs($this->diner())
            ->post('/contact', [
                'name' => 'Karen Felix',
                'email' => 'karen@example.com',
                'subject' => 'Table for eight',
                'body' => 'Do you have room for eight people on Saturday evening at seven?',
            ])
            ->assertRedirect('/contact')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('messages', [
            'name' => 'Karen Felix',
            'email' => 'karen@example.com',
            'subject' => 'Table for eight',
        ]);
    }

    public function test_every_field_is_required(): void
    {
        $this->actingAs($this->diner())
            ->post('/contact', [
                'name' => 'X',
                'email' => 'not-an-email',
                'subject' => '',
                'body' => 'short',
            ])
            ->assertSessionHasErrors(['name', 'email', 'subject', 'body']);

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_an_ajax_submission_returns_json(): void
    {
        $this->actingAs($this->diner())
            ->postJson('/contact', [
                'name' => 'Dwayne Charles',
                'email' => 'dwayne@example.com',
                'subject' => 'Catering enquiry',
                'body' => 'Could you cater a graduation lunch for thirty people in July?',
            ])
            ->assertOk()
            ->assertSee('Thank you');

        $this->assertDatabaseHas('messages', ['email' => 'dwayne@example.com']);
    }

    public function test_the_form_is_prefilled_with_the_signed_in_details(): void
    {
        $user = User::factory()->create([
            'name' => 'Priya Balgobin',
            'email' => 'priya@example.com',
        ]);

        $this->actingAs($user)
            ->get('/contact')
            ->assertOk()
            ->assertSee('Priya Balgobin')
            ->assertSee('priya@example.com');
    }
}
