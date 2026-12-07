@extends('layouts.app', ['title' => $heading])

@section('content')
<section class="admin">
    <div class="container">
        <header class="admin-head">
            <p class="eyebrow">Manage</p>
            <h1>{{ $heading }}</h1>
            <p class="admin-head__text">
                The dish appears on the public menu as soon as it is saved and marked
                available. Prices are in East Caribbean dollars.
            </p>
        </header>

        @include('admin.partials.nav')

        <div class="admin-panel admin-panel--form">
            <form method="POST" action="{{ $action }}" novalidate>
                @csrf
                @if ($method !== 'POST')
                    @method($method)
                @endif

                <div class="row gy-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="name">Dish name</label>
                        <input class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" type="text" required minlength="2" maxlength="80"
                               value="{{ old('name', $item->name) }}">
                        @error('name')
                            <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="category_id">Section</label>
                        <select class="form-select @error('category_id') is-invalid @enderror"
                                id="category_id" name="category_id" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected((int) old('category_id', $item->category_id ?? $categories->first()?->id) === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-6 col-md-4">
                        <label class="form-label" for="price">Price (EC$)</label>
                        <input class="form-control @error('price') is-invalid @enderror"
                               id="price" name="price" type="number" required min="0" max="9999" step="0.01"
                               value="{{ old('price', $item->price) }}">
                        @error('price')
                            <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-6 col-md-4">
                        <label class="form-label" for="position">Order in section</label>
                        <input class="form-control @error('position') is-invalid @enderror"
                               id="position" name="position" type="number" required min="0" max="999" step="1"
                               value="{{ old('position', $item->position) }}">
                        <p class="form-text">Lower numbers are listed first.</p>
                        @error('position')
                            <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label" for="image">Photograph</label>
                        <select class="form-select @error('image') is-invalid @enderror" id="image" name="image">
                            <option value="">No photograph</option>
                            @foreach ($images as $image)
                                <option value="{{ $image }}" @selected(old('image', $item->image) === $image)>
                                    {{ $image }}
                                </option>
                            @endforeach
                        </select>
                        @error('image')
                            <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description" name="description" rows="4" maxlength="2000"
                                  placeholder="What is in the dish, and how is it cooked?">{{ old('description', $item->description) }}</textarea>
                        @error('description')
                            <p class="invalid-feedback">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input type="hidden" name="is_available" value="0">
                            <input class="form-check-input" id="is_available" name="is_available"
                                   type="checkbox" value="1"
                                   @checked(old('is_available', $item->exists ? $item->is_available : true))>
                            <label class="form-check-label" for="is_available">
                                Show this dish on the public menu
                            </label>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button class="btn btn-spice" type="submit">{{ $submitLabel }}</button>
                    <a class="btn btn-outline-dark" href="{{ route('admin.menu.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
