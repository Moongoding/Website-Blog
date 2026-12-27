@extends('layouts.main')

@section('container')
    @php
        $palettes = [
            ['#4f46e5', '#9333ea'],
            ['#0ea5e9', '#2563eb'],
            ['#059669', '#0d9488'],
            ['#ea580c', '#db2777'],
            ['#7c3aed', '#c026d3'],
            ['#0891b2', '#4f46e5'],
        ];
    @endphp

    <section class="container py-4 py-lg-5">
        <div class="text-center mx-auto mb-5" style="max-width: 640px;">
            <span class="section-eyebrow">Jelajahi Topik</span>
            <h1 class="section-title display-6 mt-2 mb-3">Kategori Artikel</h1>
            <p class="text-secondary mb-0">
                Pilih topik yang ingin Anda perdalam. Setiap kategori berisi kumpulan artikel yang ditulis oleh para author.
            </p>
        </div>

        @if ($categories->count())
            <div class="row g-4">
                @foreach ($categories as $category)
                    @php $palette = $palettes[$loop->index % count($palettes)]; @endphp
                    <div class="col-sm-6 col-lg-4">
                        <a href="{{ route('posts.index', ['category' => $category->slug]) }}" class="category-card">
                            <div class="category-card-head" style="--g1: {{ $palette[0] }}; --g2: {{ $palette[1] }};">
                                <i class="bi bi-collection"></i>
                            </div>
                            <div class="category-card-body">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div>
                                        <h2 class="category-card-name h5 mb-1">{{ $category->name }}</h2>
                                        <span class="text-secondary small">{{ $category->posts_count }} artikel</span>
                                    </div>
                                    <span class="btn btn-icon" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="toolbar-card empty-state">
                <i class="bi bi-tags"></i>
                <h2 class="h5 fw-bold text-body">Belum ada kategori</h2>
                <p class="mb-0">Kategori akan muncul di sini setelah dibuat oleh administrator.</p>
            </div>
        @endif
    </section>
@endsection
