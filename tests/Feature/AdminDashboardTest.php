<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The dashboard: who may open it, and what it can do to the menu and inbox.
 */
class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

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
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/menu')->assertRedirect('/login');
        $this->get('/admin/messages')->assertRedirect('/login');
    }

    public function test_a_member_is_refused(): void
    {
        $this->actingAs($this->member())->get('/admin')->assertForbidden();
        $this->actingAs($this->member())->get('/admin/menu')->assertForbidden();
        $this->actingAs($this->member())->get('/admin/messages')->assertForbidden();
    }

    public function test_an_admin_sees_the_dashboard(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk()
            ->assertSee('The kitchen at a glance')
            ->assertSee('Unread messages');
    }

    public function test_the_inbox_lists_messages_and_can_mark_them_read(): void
    {
        $message = Message::factory()->create([
            'subject' => 'A question about the menu',
            'is_read' => false,
        ]);

        $this->actingAs($this->admin())
            ->get('/admin/messages')
            ->assertOk()
            ->assertSee('A question about the menu');

        $this->actingAs($this->admin())
            ->post("/admin/messages/{$message->id}/read")
            ->assertRedirect();

        $this->assertTrue($message->fresh()->is_read);
    }

    public function test_an_admin_can_delete_a_message(): void
    {
        $message = Message::factory()->create();

        $this->actingAs($this->admin())
            ->delete("/admin/messages/{$message->id}")
            ->assertRedirect();

        $this->assertDatabaseMissing('messages', ['id' => $message->id]);
    }

    public function test_an_admin_can_add_a_dish(): void
    {
        $category = Category::factory()->create();

        $this->actingAs($this->admin())
            ->post('/admin/menu', [
                'category_id' => $category->id,
                'name' => 'Nutmeg Stew',
                'description' => 'A dish written by the tests.',
                'price' => '19.50',
                'image' => 'menu-roti.jpg',
                'position' => '7',
                'is_available' => '1',
            ])
            ->assertRedirect('/admin/menu');

        $this->assertDatabaseHas('menu_items', [
            'name' => 'Nutmeg Stew',
            'price' => 19.50,
            'is_available' => true,
        ]);

        // The dish is readable on the public menu, with its cents intact.
        $this->actingAs($this->admin())
            ->get('/menu')
            ->assertOk()
            ->assertSee('Nutmeg Stew')
            ->assertSee('EC$19.50');
    }

    public function test_an_invalid_dish_is_refused(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/menu', [
                'category_id' => 99999,
                'name' => 'X',
                'price' => '-5',
                'position' => '-1',
            ])
            ->assertSessionHasErrors(['category_id', 'name', 'price', 'position']);

        $this->assertDatabaseCount('menu_items', 0);
    }

    public function test_an_admin_can_edit_a_dish(): void
    {
        $item = MenuItem::factory()->create(['name' => 'Old Name', 'price' => 10]);

        $this->actingAs($this->admin())
            ->put("/admin/menu/{$item->id}", [
                'category_id' => $item->category_id,
                'name' => 'New Name',
                'description' => 'Updated by the tests.',
                'price' => '24',
                'position' => '2',
                'is_available' => '0',
            ])
            ->assertRedirect('/admin/menu');

        $item->refresh();

        $this->assertSame('New Name', $item->name);
        $this->assertFalse($item->is_available);
        $this->assertSame('EC$24', $item->formattedPrice());
    }

    public function test_an_admin_can_delete_a_dish(): void
    {
        $item = MenuItem::factory()->create();

        $this->actingAs($this->admin())
            ->delete("/admin/menu/{$item->id}")
            ->assertRedirect('/admin/menu');

        $this->assertDatabaseMissing('menu_items', ['id' => $item->id]);
    }
}
