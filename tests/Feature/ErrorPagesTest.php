<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The error pages.
 *
 * A wrong address or a refused action used to fall through to the framework's
 * own unstyled page. These tests hold the branded replacement in place: every
 * error keeps the site's shell, its palette and its theme switch, and always
 * offers a way back into the site.
 */
class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_missing_page_renders_the_branded_404(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get('/this-page-does-not-exist');

        $response->assertNotFound()
            ->assertSee('error-page', false)
            ->assertSee("We can't find that page")
            ->assertSee('404')
            ->assertSee('data-theme-toggle', false)
            ->assertSee('site-nav', false);
    }

    public function test_a_refused_page_renders_the_branded_403(): void
    {
        // A signed-in diner who types a staff address by hand.
        $response = $this->actingAs(User::factory()->create(['role' => User::ROLE_MEMBER]))
            ->get('/staff');

        $response->assertForbidden()
            ->assertSee('error-page', false)
            ->assertSee('This area is for the team')
            ->assertSee('403')
            ->assertSee('data-theme-toggle', false);
    }

    public function test_the_error_page_offers_a_route_home(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/this-page-does-not-exist')
            ->assertSee('Back to the home page')
            ->assertSee('href="'.url('/').'"', false);
    }

    /**
     * The statuses a visitor can meet, and the heading each one carries. The
     * 500 and 503 pages cannot be reached through a test request without
     * tripping the debug handler, so each view is rendered directly.
     */
    public function test_every_error_view_renders_with_the_site_shell(): void
    {
        $headings = [
            '403' => 'This area is for the team',
            '404' => "We can't find that page",
            '419' => 'That form timed out',
            '429' => 'Slow down a moment',
            '500' => 'Something went wrong on our side',
            '503' => "We're briefly closed",
        ];

        foreach ($headings as $code => $heading) {
            $html = view("errors.{$code}")->render();

            $this->assertStringContainsString('error-page', $html, "errors.{$code} keeps the error shell");
            // The heading is echoed through {{ }} in the view, so the rendered
            // markup carries its escaped form (an apostrophe becomes &#039;).
            $this->assertStringContainsString(e($heading), $html, "errors.{$code} shows its heading");
            $this->assertStringContainsString($code, $html, "errors.{$code} shows its status");
            $this->assertStringContainsString('data-theme-toggle', $html, "errors.{$code} keeps the theme switch");
            $this->assertStringContainsString('site-footer', $html, "errors.{$code} keeps the footer");
        }
    }
}
