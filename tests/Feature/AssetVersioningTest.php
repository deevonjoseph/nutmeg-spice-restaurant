<?php

namespace Tests\Feature;

use App\Support\AssetUrl;
use Tests\TestCase;

/**
 * The site's own stylesheet and script are served from /public with a content
 * hash in the URL. Without it a browser can keep running last week's copy
 * after a deploy, which is how a shipped feature stays invisible.
 */
class AssetVersioningTest extends TestCase
{
    public function test_the_stylesheet_and_script_carry_a_content_hash(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        foreach (['css/app.css', 'js/app.js'] as $path) {
            $hash = substr(hash_file('md5', public_path($path)), 0, 10);

            $this->assertStringContainsString(
                "{$path}?v={$hash}",
                $html,
                "The layout should point at {$path} with its content hash."
            );
        }
    }

    public function test_the_hash_follows_the_file_not_the_request(): void
    {
        // Two renders of the same file agree, and the hash is the file's own
        // digest rather than anything time-based.
        $first = AssetUrl::build('js/app.js');
        $second = AssetUrl::build('js/app.js');

        $this->assertSame($first, $second);
        $this->assertSame(
            asset('js/app.js').'?v='.substr(hash_file('md5', public_path('js/app.js')), 0, 10),
            $first
        );
    }

    public function test_a_missing_asset_still_produces_a_usable_url(): void
    {
        $this->assertSame(asset('js/does-not-exist.js'), AssetUrl::build('js/does-not-exist.js'));
    }
}
