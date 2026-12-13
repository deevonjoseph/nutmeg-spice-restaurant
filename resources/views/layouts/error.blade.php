<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Nutmeg &amp; Spice — a Grenadian kitchen in St. George's serving Oil Down, roti, fresh snapper and island drinks.">
    <meta name="theme-color" content="#fbf6ec">
    <title>{{ $title ?? 'Something went wrong' }} · Nutmeg &amp; Spice</title>

    {{-- Same early theme read as the main layout, so an error page keeps the
         reader's light or dark choice (and never flashes the wrong one). --}}
    <script>
        (function () {
            var dark = false;
            try {
                dark = window.localStorage.getItem('theme') === 'dark';
            } catch (e) {
                dark = false;
            }
            if (dark) {
                document.documentElement.setAttribute('data-bs-theme', 'dark');
            }
            var meta = document.querySelector('meta[name="theme-color"]');
            if (meta) {
                meta.setAttribute('content', dark ? '#17130f' : '#fbf6ec');
            }
        }());
    </script>

    {{-- The tab icon is the site's own logo, rasterised to the usual sizes and
         served through the content-hash helper, exactly as the main layout does. --}}
    <link rel="icon" href="{{ \App\Support\AssetUrl::build('images/favicon-32.png') }}" sizes="32x32" type="image/png">
    <link rel="icon" href="{{ \App\Support\AssetUrl::build('images/favicon.png') }}" sizes="64x64" type="image/png">
    <link rel="apple-touch-icon" href="{{ \App\Support\AssetUrl::build('images/apple-touch-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="{{ \App\Support\AssetUrl::build('vendor/bootstrap-5.3.3.min.css') }}" rel="stylesheet">
    <link href="{{ \App\Support\AssetUrl::build('css/app.css') }}" rel="stylesheet">
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>

{{-- A trim navigation: the brand and the theme switch, no menu. The error card
     itself offers the ways back into the site. --}}
<nav class="navbar navbar-expand-lg site-nav" aria-label="Main">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img class="brand-mark" src="{{ asset('images/logo-nutmeg.jpg') }}"
                 alt="" width="38" height="38" decoding="async">
            <span class="brand-text">
                <strong>Nutmeg &amp; Spice</strong>
                <small>St. George's · Grenada</small>
            </span>
        </a>

        <button class="theme-toggle ms-auto" type="button" data-theme-toggle
                aria-label="Switch to dark mode" aria-pressed="false" title="Switch to dark mode">
            <svg class="theme-toggle__moon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
            </svg>
            <svg class="theme-toggle__sun" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
            </svg>
        </button>
    </div>
</nav>

<main id="main" class="site-main">
    <section class="error-page">
        <div class="container">
            <div class="error-page__inner" data-reveal>
                <p class="eyebrow">{{ $eyebrow ?? 'Something went wrong' }}</p>
                <p class="error-page__code" aria-hidden="true">{{ $code ?? '—' }}</p>
                <h1 class="display-title">{{ $heading ?? 'Something went wrong' }}</h1>
                <p class="lead-text">
                    {{ $message ?? 'The page you asked for could not be shown. Try again from the home page.' }}
                </p>

                <div class="error-page__actions">
                    <a class="btn btn-spice" href="{{ url('/') }}">Back to the home page</a>
                    <a class="btn btn-outline-dark" href="{{ route('book.create') }}">Book a table</a>
                </div>

                @hasSection('extra')
                    @yield('extra')
                @endif
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container">
        <p class="footer-brand">Nutmeg &amp; Spice</p>
        <p class="footer-text">
            12 Carenage Road · St. George's, Grenada ·
            <a href="tel:+14734401234">+1 (473) 440-1234</a>
        </p>
        <p class="footer-note">
            &copy; {{ date('Y') }} Nutmeg &amp; Spice. A fictional restaurant built for CIT coursework.
        </p>
    </div>
</footer>

<script src="{{ \App\Support\AssetUrl::build('vendor/bootstrap-5.3.3.bundle.min.js') }}"></script>
<script src="{{ \App\Support\AssetUrl::build('js/app.js') }}" defer></script>
</body>
</html>
