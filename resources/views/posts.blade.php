@extends('layouts.main')

@section('container')
    @php
        $isHome = request()->routeIs('home');
        $search = request('search');
        $currentCategory = request('category');
        $currentAuthor = request('author');
        $hasFilter = filled($search) || filled($currentCategory) || filled($currentAuthor);
        $showFeatured = $posts->onFirstPage() && ! $hasFilter && $posts->count() > 0;
        $featured = $showFeatured ? $posts->first() : null;
        $gridPosts = $showFeatured ? $posts->slice(1) : $posts;
        $keepForCategory = array_filter([
            'search' => $search,
            'author' => $currentAuthor,
        ], function ($value) {
            return filled($value);
        });
    @endphp

    @if ($isHome)
        <div class="container">
            <section class="hero">
                <span class="hero-eyebrow"><i class="bi bi-stars"></i> Blog &amp; CMS Laravel</span>
                <h1 class="hero-title">Ide, catatan, dan tutorial <span class="gradient-text">web development.</span></h1>
                <p class="hero-lead">
                    Ruang berbagi seputar Laravel, desain antarmuka, dan perjalanan karier sebagai developer.
                    Ditulis dengan rapi, dibaca dengan nyaman.
                </p>

                <form action="{{ route('posts.index') }}" method="GET" class="search-bar" role="search">
                    <i class="bi bi-search"></i>
                    <input type="search" name="search" class="form-control" placeholder="Cari artikel, tutorial, atau topik..." aria-label="Cari artikel" value="{{ $search }}">
                    <button class="btn btn-primary" type="submit">Cari</button>
                </form>

                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-value">{{ number_format($posts->total(), 0, ',', '.') }}</div>
                        <div class="hero-stat-label">Artikel dipublikasikan</div>
                    </div>
                    <div>
                        <div class="hero-stat-value">{{ $categories->count() }}</div>
                        <div class="hero-stat-label">Kategori topik</div>
                    </div>
                    <div>
                        <div class="hero-stat-value">{{ $authors->count() }}</div>
                        <div class="hero-stat-label">Penulis aktif</div>
                    </div>
                </div>
            </section>
        </div>
    @endif

    <section class="container py-4 py-lg-5">
        <div class="d-flex flex-column flex-lg-row align-items-lg-end justify-content-between gap-3 mb-4">
            <div>
                @if ($hasFilter)
                    <span class="section-eyebrow">Hasil Pencarian</span>
                    <h2 class="section-title h3 mt-2 mb-1">
                        @if (filled($search))
                            Hasil untuk &ldquo;{{ $search }}&rdquo;
                        @else
                            Artikel Terfilter
                        @endif
                    </h2>
                    <p class="text-secondary mb-0">
                        {{ number_format($posts->total(), 0, ',', '.') }} artikel ditemukan
                        @if ($categoryName) dalam <strong>{{ $categoryName }}</strong> @endif
                        @if ($authorName) oleh <strong>{{ $authorName }}</strong> @endif
                    </p>
                @elseif ($isHome)
                    <span class="section-eyebrow">Terbaru</span>
                    <h2 class="section-title h2 mt-2 mb-1">Artikel Terbaru</h2>
                    <p class="text-secondary mb-0">Pilihan tulisan terkini dari para penulis.</p>
                @else
                    <span class="section-eyebrow">Arsip</span>
                    <h2 class="section-title h2 mt-2 mb-1">Jelajahi Artikel</h2>
                    <p class="text-secondary mb-0">{{ number_format($posts->total(), 0, ',', '.') }} artikel siap dibaca.</p>
                @endif
            </div>

            <form method="GET" action="{{ route('posts.index') }}" class="d-flex align-items-center gap-2">
                @if (filled($search))
                    <input type="hidden" name="search" value="{{ $search }}">
                @endif
                @if (filled($currentCategory))
                    <input type="hidden" name="category" value="{{ $currentCategory }}">
                @endif
                <label for="authorFilter" class="form-label mb-0 small text-secondary text-nowrap">Penulis</label>
                <select id="authorFilter" name="author" class="form-select form-select-sm" onchange="this.form.submit()" style="min-width: 180px;">
                    <option value="">Semua Penulis</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->username }}" {{ $currentAuthor === $author->username ? 'selected' : '' }}>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        <div class="toolbar-card mb-4">
            @unless ($isHome)
                <form action="{{ route('posts.index') }}" method="GET" class="search-bar mb-3" role="search">
                    <i class="bi bi-search"></i>
                    @if (filled($currentCategory))
                        <input type="hidden" name="category" value="{{ $currentCategory }}">
                    @endif
                    @if (filled($currentAuthor))
                        <input type="hidden" name="author" value="{{ $currentAuthor }}">
                    @endif
                    <input type="search" name="search" class="form-control" placeholder="Cari artikel, tutorial, atau topik..." aria-label="Cari artikel" value="{{ $search }}">
                    <button class="btn btn-primary" type="submit">Cari</button>
                </form>
            @endunless

            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('posts.index', $keepForCategory) }}" class="filter-pill {{ filled($currentCategory) ? '' : 'active' }}">
                    <i class="bi bi-grid"></i> Semua
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('posts.index', array_merge($keepForCategory, ['category' => $category->slug])) }}"
                        class="filter-pill {{ $currentCategory === $category->slug ? 'active' : '' }}">
                        {{ $category->name }}
                        <span class="count">{{ $category->posts_count }}</span>
                    </a>
                @endforeach

                @if ($hasFilter)
                    <a href="{{ route('posts.index') }}" class="filter-pill ms-lg-auto text-danger">
                        <i class="bi bi-x-circle"></i> Reset filter
                    </a>
                @endif
            </div>
        </div>

        @if ($posts->count())
            @if ($featured)
                <article class="featured-card mb-5">
                    <div class="row g-0">
                        <div class="col-lg-7 position-relative">
                            <span class="featured-badge"><i class="bi bi-star-fill"></i> Artikel Pilihan</span>
                            <a href="{{ route('posts.show', $featured) }}" class="d-block h-100" aria-label="Baca {{ $featured->title }}">
                                @include('partials.post-cover', ['post' => $featured])
                            </a>
                        </div>
                        <div class="col-lg-5">
                            <div class="p-4 p-lg-5 h-100 d-flex flex-column justify-content-center">
                                <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                                    @if ($featured->category)
                                        <a href="{{ route('posts.index', ['category' => $featured->category->slug]) }}" class="category-chip mb-0">
                                            {{ $featured->category->name }}
                                        </a>
                                    @endif
                                    <span class="text-secondary small">{{ $featured->created_at->format('d M Y') }}</span>
                                </div>

                                <h2 class="featured-title mb-3">
                                    <a href="{{ route('posts.show', $featured) }}">{{ $featured->title }}</a>
                                </h2>
                                <p class="text-secondary mb-4">{{ \Illuminate\Support\Str::limit($featured->excerpt, 190) }}</p>

                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="avatar-circle" style="width: 36px; height: 36px; font-size: .85rem;">
                                            {{ strtoupper(substr(optional($featured->author)->name ?? 'A', 0, 1)) }}
                                        </span>
                                        <div>
                                            <div class="fw-semibold small">{{ optional($featured->author)->name ?? 'Anonim' }}</div>
                                            <small class="text-secondary">{{ $featured->reading_time }} min baca · {{ number_format($featured->views, 0, ',', '.') }} views</small>
                                        </div>
                                    </div>
                                    <a href="{{ route('posts.show', $featured) }}" class="btn btn-primary">
                                        Baca Artikel <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>
            @endif

            @if ($gridPosts->count())
                <div class="row g-4">
                    @foreach ($gridPosts as $post)
                        <div class="col-md-6 col-lg-4">
                            @include('partials.post-card', ['post' => $post])
                        </div>
                    @endforeach
                </div>
            @endif

            {{ $posts->links('partials.pagination') }}
        @else
            <div class="toolbar-card empty-state">
                <i class="bi bi-search"></i>
                <h3 class="h5 fw-bold text-body">Artikel tidak ditemukan</h3>
                <p class="mb-3">Coba gunakan kata kunci lain atau hapus filter yang aktif.</p>
                <a href="{{ route('posts.index') }}" class="btn btn-outline-primary btn-sm">Lihat semua artikel</a>
            </div>
        @endif
    </section>
@endsection
