@extends('layouts.app', ['title' => 'Dashboard'])

@section('content')
<section class="admin">
    <div class="container">
        <header class="admin-head">
            <p class="eyebrow">Manage</p>
            <h1>The kitchen at a glance</h1>
            <p class="admin-head__text">
                Signed in as {{ auth()->user()->name }}.
                Everything below is live: a dish you change appears on the public
                menu the next time someone opens it.
            </p>
        </header>

        @include('admin.partials.nav')

        <div class="admin-stats">
            <article class="admin-stat">
                <span class="admin-stat__label">Dishes on the menu</span>
                <strong class="admin-stat__value">{{ $stats['dishes'] }}</strong>
                <span class="admin-stat__hint">{{ $stats['available'] }} shown to guests</span>
            </article>

            <article class="admin-stat {{ $stats['unread'] > 0 ? 'admin-stat--attention' : '' }}">
                <span class="admin-stat__label">Unread messages</span>
                <strong class="admin-stat__value">{{ $stats['unread'] }}</strong>
                <span class="admin-stat__hint">{{ $stats['messages'] }} in total</span>
            </article>

            <article class="admin-stat">
                <span class="admin-stat__label">Menu sections</span>
                <strong class="admin-stat__value">{{ $categories->count() }}</strong>
                <span class="admin-stat__hint">{{ $categories->pluck('name')->join(', ') }}</span>
            </article>
        </div>

        <div class="row gy-4">
            <div class="col-12 col-lg-7">
                <section class="admin-panel" aria-labelledby="latest-messages">
                    <header class="admin-panel__head">
                        <h2 id="latest-messages">Latest messages</h2>
                        <a href="{{ route('admin.messages.index') }}">Open the inbox</a>
                    </header>

                    @forelse ($recent as $message)
                        <article class="admin-message {{ $message->is_read ? '' : 'is-unread' }}">
                            <div>
                                <p class="admin-message__meta">
                                    {{ $message->name }}
                                    <span aria-hidden="true">·</span>
                                    {{ $message->created_at->diffForHumans() }}
                                </p>
                                <h3 class="admin-message__subject">{{ $message->subject }}</h3>
                                <p class="admin-message__snippet">{{ \Illuminate\Support\Str::limit($message->body, 110) }}</p>
                            </div>
                            @unless ($message->is_read)
                                <span class="badge-unread">New</span>
                            @endunless
                        </article>
                    @empty
                        <p class="admin-empty">Nothing in the inbox yet. Messages from the contact form will appear here.</p>
                    @endforelse
                </section>
            </div>

            <div class="col-12 col-lg-5">
                <section class="admin-panel" aria-labelledby="menu-today">
                    <header class="admin-panel__head">
                        <h2 id="menu-today">The menu today</h2>
                        <a href="{{ route('admin.menu.index') }}">Manage dishes</a>
                    </header>

                    <ul class="admin-category-list">
                        @foreach ($categories as $category)
                            <li>
                                <span>{{ $category->name }}</span>
                                <strong>{{ $category->menu_items_count }}</strong>
                            </li>
                        @endforeach
                    </ul>

                    <a class="btn btn-spice w-100 mt-3" href="{{ route('admin.menu.create') }}">Add a dish</a>
                </section>
            </div>
        </div>
    </div>
</section>
@endsection
