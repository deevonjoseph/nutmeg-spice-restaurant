@extends('layouts.app', ['title' => 'Menu management'])

@section('content')
<section class="admin">
    <div class="container">
        <header class="admin-head">
            <p class="eyebrow">Manage</p>
            <h1>The menu</h1>
            <p class="admin-head__text">
                {{ $items->count() }} {{ \Illuminate\Support\Str::plural('dish', $items->count()) }}
                across {{ $categories->count() }} {{ \Illuminate\Support\Str::plural('section', $categories->count()) }}.
                Changes appear on the public menu immediately.
            </p>
        </header>

        @include('admin.partials.nav')

        <p class="mb-4">
            <a class="btn btn-spice" href="{{ route('admin.menu.create') }}">Add a dish</a>
        </p>

        @foreach ($categories as $category)
            @php($group = $items->where('category_id', $category->id))

            <section class="admin-panel" aria-labelledby="section-{{ $category->slug }}">
                <header class="admin-panel__head">
                    <h2 id="section-{{ $category->slug }}">{{ $category->name }}</h2>
                    <span class="admin-panel__count">
                        {{ $group->count() }} {{ \Illuminate\Support\Str::plural('dish', $group->count()) }}
                    </span>
                </header>

                <div class="table-responsive">
                    <table class="table admin-table align-middle">
                        <thead>
                            <tr>
                                <th scope="col">Dish</th>
                                <th scope="col">Price</th>
                                <th scope="col">Photo</th>
                                <th scope="col">Status</th>
                                <th scope="col"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($group as $item)
                                <tr>
                                    <th scope="row">
                                        {{ $item->name }}
                                        <span class="admin-table__hint">{{ \Illuminate\Support\Str::limit($item->description, 64) }}</span>
                                    </th>
                                    <td>{{ $item->formattedPrice() }}</td>
                                    <td>{{ $item->image ? 'Yes' : '—' }}</td>
                                    <td>
                                        @if ($item->is_available)
                                            <span class="pill pill--ok">On the menu</span>
                                        @else
                                            <span class="pill">Hidden</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-outline-dark btn-sm"
                                           href="{{ route('admin.menu.edit', $item) }}">Edit</a>

                                        <form class="d-inline" method="POST"
                                              action="{{ route('admin.menu.destroy', $item) }}"
                                              data-confirm="Remove {{ $item->name }} from the menu? This cannot be undone.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="admin-empty">No dishes in this section yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endforeach
    </div>
</section>
@endsection
