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

    /**
     * The two JavaScript libraries the site leans on are served from this
     * site's own /vendor folder, not a public CDN.
     *
     * When a network, a firewall or a browser extension drops a CDN script,
     * the page still looks finished but the code that drives the booking
     * confirmation card and the navigation simply never runs — a silent
     * failure a visitor cannot see or report. Loading the pinned copies from
     * our own origin removes that whole class of failure.
     */
    public function test_the_javascript_libraries_are_served_from_this_site(): void
    {
        $html = $this->get('/login')->assertOk()->getContent();

        // Bootstrap and jQuery are named, so a future edit that pulls them
        // back off a CDN fails here rather than in a visitor's browser.
        $this->assertStringContainsString('vendor/bootstrap-5.3.3.bundle.min.js', $html);
        $this->assertStringContainsString('vendor/jquery-3.7.1.min.js', $html);

        foreach (['code.jquery.com', 'cdn.jsdelivr.net'] as $cdn) {
            $this->assertStringNotContainsString(
                $cdn,
                $html,
                "The page should not load JavaScript from {$cdn}; serve it from /vendor instead."
            );
        }

        // The files the page points at must actually be shipped in /public.
        foreach (['vendor/bootstrap-5.3.3.bundle.min.js', 'vendor/jquery-3.7.1.min.js'] as $path) {
            $this->assertFileExists(public_path($path));
        }
    }
}
