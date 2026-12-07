@extends('layouts.app', ['title' => 'Gallery'])

@section('content')
<section class="page-head">
    <div class="container" data-reveal>
        <p class="eyebrow">Gallery</p>
        <h1 class="display-title">The food, the room, the island</h1>
        <p class="lead-text">
            Select any photograph to open it larger. Every image has a caption
            and a description for screen readers.
        </p>
    </div>
</section>

<section class="section section--tight-top">
    <div class="container">
        <div class="gallery-grid">
            @foreach ($photos as $index => $photo)
                <button type="button" class="gallery-tile" data-reveal
                        data-lightbox="{{ $index }}"
                        data-full="{{ asset('images/'.$photo['file']) }}"
                        data-alt="{{ $photo['alt'] }}"
                        data-caption="{{ $photo['caption'] }}"
                        aria-label="Open the photograph: {{ $photo['caption'] }}">
                    <img src="{{ asset('images/'.$photo['file']) }}" alt="{{ $photo['alt'] }}"
                         loading="lazy" width="400" height="300" class="gallery-tile__image">
                    <span class="gallery-tile__caption" aria-hidden="true">{{ $photo['caption'] }}</span>
                </button>
            @endforeach
        </div>
    </div>
</section>

{{-- The lightbox is built by js/app.js when a tile is chosen. --}}
<div class="lightbox" data-lightbox-panel hidden role="dialog" aria-modal="true" aria-label="Photograph">
    <button type="button" class="lightbox__close" data-lightbox-close aria-label="Close the photograph">&times;</button>
    <figure class="lightbox__figure">
        <img src="" alt="" class="lightbox__image" data-lightbox-image>
        <figcaption class="lightbox__caption" data-lightbox-caption></figcaption>
    </figure>
    <button type="button" class="lightbox__nav lightbox__nav--prev" data-lightbox-prev
            aria-label="Previous photograph">&lsaquo;</button>
    <button type="button" class="lightbox__nav lightbox__nav--next" data-lightbox-next
            aria-label="Next photograph">&rsaquo;</button>
</div>
@endsection
