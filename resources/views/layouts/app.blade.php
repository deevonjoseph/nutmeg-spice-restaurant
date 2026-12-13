<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Nutmeg & Spice — a Grenadian kitchen in St. George's serving Oil Down, roti, fresh snapper and island drinks.">
    <meta name="theme-color" content="#fbf6ec">
    <title>{{ $title ?? 'Nutmeg & Spice' }} · Nutmeg &amp; Spice</title>

    {{-- Apply a remembered dark choice before the first paint, so the page
         never flashes light and then switches. A first visit always starts
         light; the toggle in the navigation is what turns dark on. --}}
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

    {{-- The tab icon is the site's own logo (public/images/logo-nutmeg.jpg),
         rasterised to the sizes a browser tab and a phone home screen ask for,
         and served through the same content-hash helper as the stylesheet so a
         changed logo cannot leave a stale icon behind. --}}
    <link rel="icon" href="{{ \App\Support\AssetUrl::build('images/favicon-32.png') }}" sizes="32x32" type="image/png">
    <link rel="icon" href="{{ \App\Support\AssetUrl::build('images/favicon.png') }}" sizes="64x64" type="image/png">
    <link rel="apple-touch-icon" href="{{ \App\Support\AssetUrl::build('images/apple-touch-icon.png') }}">

    {{-- Fonts: Fraunces for headings, Inter for everything else. --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap supplies the grid and the components; the identity comes
         from css/app.css, which is loaded afterwards so it can override.
         Bootstrap and jQuery are served from this site's own /vendor folder
         rather than a public CDN: see the note at the foot of this layout. --}}
    <link href="{{ \App\Support\AssetUrl::build('vendor/bootstrap-5.3.3.min.css') }}" rel="stylesheet">
    {{-- The site's own stylesheet and script carry a content hash so a deploy
         that changes them cannot be masked by a browser's cached copy. --}}
    <link href="{{ \App\Support\AssetUrl::build('css/app.css') }}" rel="stylesheet">

    @stack('head')
</head>
<body>
<a class="skip-link" href="#main">Skip to main content</a>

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

        <button class="theme-toggle ms-auto ms-lg-3 order-lg-last" type="button" data-theme-toggle
                aria-label="Switch to dark mode" aria-pressed="false" title="Switch to dark mode">
            <svg class="theme-toggle__moon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
            </svg>
            <svg class="theme-toggle__sun" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
            </svg>
        </button>

        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#primaryNav"
                aria-controls="primaryNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="primaryNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('menu') }}">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('gallery') }}">Gallery</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('book.create') }}">Book a table</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('bookings.mine') ? 'active' : '' }}"
                           href="{{ route('bookings.mine') }}">My bookings</a>
                    </li>

                    @if (auth()->user()->isStaff())
                        <li class="nav-item">
                            <a class="nav-link nav-link--accent" href="{{ route('staff.dashboard') }}">
                                Service board
                                @if ($unreadCount > 0)
                                    <span class="nav-badge" aria-label="{{ $unreadCount }} unread messages">{{ $unreadCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endif
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link nav-link--accent" href="{{ route('admin.dashboard') }}">
                                Dashboard
                            </a>
                        </li>
                    @endif
                    <li class="nav-item ms-lg-2">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-dark btn-sm nav-signout"
                                    title="Sign out of your account">Sign out</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item ms-lg-2"><a class="nav-link" href="{{ route('login') }}">Sign in</a></li>
                    <li class="nav-item ms-lg-1">
                        <a class="btn btn-spice btn-sm" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

@if (session('status'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="status">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Dismiss"></button>
        </div>
    </div>
@endif

<main id="main" class="site-main">
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-12 col-lg-4">
                <p class="footer-brand">Nutmeg &amp; Spice</p>
                <p class="footer-text">
                    A small Grenadian kitchen on the Carenage, cooking the food we grew up
                    with since 2019.
                </p>
            </div>

            <div class="col-6 col-lg-3">
                <h2 class="footer-heading">Visit</h2>
                <address class="footer-text">
                    12 Carenage Road<br>
                    St. George's, Grenada<br>
                    <a href="tel:+14734401234">+1 (473) 440-1234</a>
                </address>
                <a class="footer-link"
                   href="https://www.google.com/maps/search/?api=1&amp;query=Carenage%20St%20George%27s%20Grenada"
                   target="_blank" rel="noopener">Open in maps
                    <span class="visually-hidden">(opens in a new tab)</span></a>
            </div>

            <div class="col-6 col-lg-2">
                <h2 class="footer-heading">Hours</h2>
                <p class="footer-text">
                    Mon – Sat<br>11:00 – 22:00<br>
                    Sunday closed
                </p>
            </div>

            <div class="col-12 col-lg-3">
                <h2 class="footer-heading">Elsewhere</h2>
                <ul class="footer-list">
                    <li><a class="footer-link" href="https://www.instagram.com/" target="_blank" rel="noopener">Instagram<span class="visually-hidden"> (opens in a new tab)</span></a></li>
                    <li><a class="footer-link" href="https://www.facebook.com/" target="_blank" rel="noopener">Facebook<span class="visually-hidden"> (opens in a new tab)</span></a></li>
                    <li><a class="footer-link" href="https://www.tripadvisor.com/" target="_blank" rel="noopener">TripAdvisor<span class="visually-hidden"> (opens in a new tab)</span></a></li>
                </ul>
            </div>
        </div>

        <p class="footer-note">
            &copy; {{ date('Y') }} Nutmeg &amp; Spice. A fictional restaurant built for CIT coursework.
        </p>
    </div>
</footer>

<!-- Bootstrap and jQuery are served from this site's own /vendor folder, not
     from a public CDN. A CDN script that a network, a firewall or a browser
     extension decides not to run leaves the page looking normal while the
     JavaScript that drives the confirmation card, the menus and the alerts is
     simply absent — the components then do nothing, with no error a visitor
     could act on. Hosting the pinned copies ourselves means those libraries
     load from the same origin as the site and cannot be dropped without the
     site itself failing to load. -->
<script src="{{ \App\Support\AssetUrl::build('vendor/bootstrap-5.3.3.bundle.min.js') }}"></script>
{{-- jQuery is on the course's approved list and is used for the contact form
     and the booking confirmation's Ajax submission in js/app.js. --}}
<script src="{{ \App\Support\AssetUrl::build('vendor/jquery-3.7.1.min.js') }}"></script>
<script src="{{ \App\Support\AssetUrl::build('js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
