@extends('layouts.app', ['title' => 'Inbox'])

@section('content')
<section class="admin">
    <div class="container">
        <header class="admin-head">
            <p class="eyebrow">Manage</p>
            <h1>The inbox</h1>
            <p class="admin-head__text">
                {{ $unread }} unread {{ \Illuminate\Support\Str::plural('message', $unread) }}.
                Every note here arrived through the contact form and is stored in the
                database — nothing is sent by email, so nothing is lost to a spam folder.
            </p>
        </header>

        @include('admin.partials.nav')

        <div class="admin-list">
            @forelse ($messages as $message)
                <article class="admin-message {{ $message->is_read ? '' : 'is-unread' }}">
                    <div class="admin-message__body">
                        <p class="admin-message__meta">
                            <strong>{{ $message->name }}</strong>
                            &lt;{{ $message->email }}&gt;
                            <span aria-hidden="true">·</span>
                            <time datetime="{{ $message->created_at->toIso8601String() }}">
                                {{ $message->created_at->format('D j M Y, g:i A') }}
                            </time>
                        </p>

                        <h2 class="admin-message__subject">
                            {{ $message->subject }}
                            @unless ($message->is_read)
                                <span class="badge-unread">New</span>
                            @endunless
                        </h2>

                        <p class="admin-message__text">{{ $message->body }}</p>

                        <a class="admin-message__reply" href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}">
                            Reply by email
                        </a>
                    </div>

                    <div class="admin-message__actions">
                        <form method="POST" action="{{ route('admin.messages.read', $message) }}">
                            @csrf
                            <button class="btn btn-outline-dark btn-sm" type="submit">
                                {{ $message->is_read ? 'Mark unread' : 'Mark read' }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.messages.destroy', $message) }}"
                              data-confirm="Delete the message from {{ $message->name }}? This cannot be undone.">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="admin-panel">
                    <p class="admin-empty">The inbox is empty. Messages from the contact form will appear here.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $messages->links() }}
        </div>
    </div>
</section>
@endsection
