@extends('layouts.app', ['title' => 'Menu'])

@section('content')
<section class="page-head">
    <div class="container" data-reveal>
        <p class="eyebrow">The menu</p>
        <h1 class="display-title">Everything we serve today</h1>
        <p class="lead-text">
            Prices are in Eastern Caribbean dollars. The board changes with the
            market, so what is here today may be gone tomorrow.
        </p>
    </div>
</section>

<section class="section section--tight-top">
    <div class="container">
        {{-- Filter controls. The filtering itself is done in js/app.js, so the
             page still lists every dish when the script is switched off. --}}
        <div class="menu-controls" data-reveal>
            <div class="menu-filters" role="group" aria-label="Filter the menu by section">
                <button type="button" class="filter-chip is-active" data-filter="all"
                        aria-pressed="true">Everything</button>

                @foreach ($categories as $category)
                    <button type="button" class="filter-chip" data-filter="{{ $category->slug }}"
                            aria-pressed="false">
                        {{ $category->name }}
                        <span class="filter-chip__count">{{ $category->menuItems->count() }}</span>
                    </button>
                @endforeach
            </div>

            <div class="menu-search">
                <label class="visually-hidden" for="menuSearch">Search the menu</label>
                <input type="search" id="menuSearch" class="form-control"
                       placeholder="Search a dish, for example roti"
                       autocomplete="off" data-menu-search>
            </div>
        </div>

        <p class="menu-status" role="status" data-menu-status>
            Showing all {{ $categories->sum(fn ($category) => $category->menuItems->count()) }} dishes.
        </p>

        @foreach ($categories as $category)
            <section class="menu-section" data-category-section="{{ $category->slug }}" data-reveal>
                <div class="menu-section__head">
                    <h2 class="menu-section__title">{{ $category->name }}</h2>
                    <p class="menu-section__note">{{ $category->description }}</p>
                </div>

                <ul class="menu-list">
                    @foreach ($category->menuItems as $dish)
                        <li class="menu-item" data-menu-item
                            data-category="{{ $category->slug }}"
                            data-name="{{ strtolower($dish->name.' '.$dish->description) }}">
                            <div class="menu-item__main">
                                <h3 class="menu-item__name">{{ $dish->name }}</h3>
                                <p class="menu-item__text">{{ $dish->description }}</p>
                            </div>

                            <span class="menu-item__price" aria-label="Price">{{ $dish->formattedPrice() }}</span>

                            @if ($dish->image)
                                <img class="menu-item__image" src="{{ asset('images/'.$dish->image) }}"
                                     alt="{{ $dish->name }}" loading="lazy" width="96" height="72">
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach

        <p class="menu-empty" data-menu-empty hidden>
            Nothing on the menu matches that. Try another word, or
            <button type="button" class="link-button" data-menu-reset>show everything</button>.
        </p>
    </div>
</section>
@endsection
