@extends('layouts.app', ['title' => '86 board'])

@section('content')
<section class="admin staff">
    <div class="container">
        <header class="admin-head">
            <p class="eyebrow">Front of house</p>
            <h1>The 86 board</h1>
            <p class="admin-head__text">
                When the kitchen runs out of a dish, take it off the menu in one
                press. The public menu reads the same flag, so guests see the
                change immediately — and pressing again puts it back.
            </p>
        </header>

        @include('staff.partials.nav')

        @foreach ($categories as $category)
            @php($group = $items->where('category_id', $category->id))

            @if ($group->isNotEmpty())
                <section class="admin-panel" aria-labelledby="section-{{ $category->slug }}">
                    <header class="admin-panel__head">
                        <h2 id="section-{{ $category->slug }}">{{ $category->name }}</h2>
                        <span class="admin-panel__count">
                            {{ $group->where('is_available', false)->count() }} of
                            {{ $group->count() }} off the menu
                        </span>
                    </header>

                    <div class="table-responsive">
                        <table class="table admin-table align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">Dish</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Status</th>
                                    <th scope="col"><span class="visually-hidden">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($group as $item)
                                    <tr class="{{ $item->is_available ? '' : 'is-eighty-sixed' }}">
                                        <th scope="row">
                                            {{ $item->name }}
                                            <span class="admin-table__hint">{{ \Illuminate\Support\Str::limit($item->description, 64) }}</span>
                                        </th>
                                        <td>{{ $item->formattedPrice() }}</td>
                                        <td>
                                            @if ($item->is_available)
                                                <span class="pill pill--ok">On the menu</span>
                                            @else
                                                <span class="pill pill--muted">86 — off</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <form method="POST" action="{{ route('staff.menu.toggle', $item) }}">
                                                @csrf
                                                <button class="btn {{ $item->is_available ? 'btn-outline-danger' : 'btn-spice' }} btn-sm"
                                                        type="submit">
                                                    {{ $item->is_available ? 'Mark 86' : 'Put back on' }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        @endforeach

        @if ($items->isEmpty())
            <div class="admin-panel">
                <p class="admin-empty">The menu is empty. An owner adds dishes from the dashboard.</p>
            </div>
        @endif
    </div>
</section>
@endsection
