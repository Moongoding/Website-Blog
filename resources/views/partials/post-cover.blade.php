@php
    $palettes = [
        ['#4f46e5', '#9333ea'],
        ['#0ea5e9', '#2563eb'],
        ['#059669', '#0d9488'],
        ['#ea580c', '#db2777'],
        ['#7c3aed', '#c026d3'],
        ['#0891b2', '#4f46e5'],
    ];
    $palette = $palettes[$post->id % count($palettes)];
    $categoryName = optional($post->category)->name ?? 'Artikel';
@endphp

<div class="post-cover">
    @if ($post->image)
        <img src="{{ $post->image_url }}" alt="Sampul artikel {{ $post->title }}" loading="lazy">
    @else
        <div class="post-cover-fallback" style="--g1: {{ $palette[0] }}; --g2: {{ $palette[1] }};" aria-hidden="true">
            <i class="bi bi-journal-richtext"></i>
            <span class="post-cover-category">{{ $categoryName }}</span>
        </div>
    @endif
</div>
