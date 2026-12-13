<?php

namespace App\Support;

/**
 * Public asset URLs that change when the file changes.
 *
 * The site serves its own css and js straight out of /public, so without a
 * version a browser can keep showing last week's copy after a deploy. That is
 * how a freshly shipped feature ends up hidden behind a stale cache — the new
 * markup arrives while the old script that drives it does not.
 *
 * Appending a short hash of the file's contents makes the URL new whenever the
 * file is, and leaves it alone when the file has not moved. The file is read
 * at most once per request, and the answer is remembered for the rest of it.
 */
class AssetUrl
{
    /**
     * Content hashes already worked out this request, keyed by asset path.
     *
     * @var array<string, string|null>
     */
    private static array $versions = [];

    /**
     * Build the public URL for an asset, carrying its content hash.
     */
    public static function build(string $path): string
    {
        $version = self::$versions[$path] ??= self::version($path);

        return asset($path).($version ? '?v='.$version : '');
    }

    /**
     * The first ten characters of the file's MD5, or null when it is missing,
     * so a stray path still produces a usable URL rather than a broken one.
     */
    private static function version(string $path): ?string
    {
        $file = public_path($path);

        return is_file($file) ? substr(hash_file('md5', $file), 0, 10) : null;
    }
}
