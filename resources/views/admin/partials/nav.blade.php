<nav class="admin-nav" aria-label="Dashboard sections">
    <a class="admin-nav__link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"
       href="{{ route('admin.dashboard') }}"
       @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
        Overview
    </a>

    <a class="admin-nav__link {{ request()->routeIs('admin.messages.*') ? 'is-active' : '' }}"
       href="{{ route('admin.messages.index') }}"
       @if (request()->routeIs('admin.messages.*')) aria-current="page" @endif>
        Inbox
        @if ($unreadCount > 0)
            <span class="admin-nav__badge" aria-label="{{ $unreadCount }} unread">{{ $unreadCount }}</span>
        @endif
    </a>

    <a class="admin-nav__link {{ request()->routeIs('admin.bookings.*') ? 'is-active' : '' }}"
       href="{{ route('admin.bookings.index') }}"
       @if (request()->routeIs('admin.bookings.*')) aria-current="page" @endif>
        Reservations
    </a>

    <a class="admin-nav__link {{ request()->routeIs('admin.menu.*') ? 'is-active' : '' }}"
       href="{{ route('admin.menu.index') }}"
       @if (request()->routeIs('admin.menu.*')) aria-current="page" @endif>
        Menu
    </a>
</nav>
