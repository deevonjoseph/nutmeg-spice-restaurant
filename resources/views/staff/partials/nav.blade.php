<nav class="admin-nav" aria-label="Service board sections">
    <a class="admin-nav__link {{ request()->routeIs('staff.dashboard') ? 'is-active' : '' }}"
       href="{{ route('staff.dashboard') }}"
       @if (request()->routeIs('staff.dashboard')) aria-current="page" @endif>
        Today
    </a>

    <a class="admin-nav__link {{ request()->routeIs('staff.bookings.*') ? 'is-active' : '' }}"
       href="{{ route('staff.bookings.index') }}"
       @if (request()->routeIs('staff.bookings.*')) aria-current="page" @endif>
        Reservations
    </a>

    <a class="admin-nav__link {{ request()->routeIs('staff.menu.*') ? 'is-active' : '' }}"
       href="{{ route('staff.menu.index') }}"
       @if (request()->routeIs('staff.menu.*')) aria-current="page" @endif>
        86 board
    </a>

    <a class="admin-nav__link {{ request()->routeIs('staff.messages.*') ? 'is-active' : '' }}"
       href="{{ route('staff.messages.index') }}"
       @if (request()->routeIs('staff.messages.*')) aria-current="page" @endif>
        Inbox
        @if ($unreadCount > 0)
            <span class="admin-nav__badge" aria-label="{{ $unreadCount }} unread">{{ $unreadCount }}</span>
        @endif
    </a>
</nav>