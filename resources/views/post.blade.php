@extends('layouts.main')

@push('meta')
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $post->title }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($post->excerpt, 160) }}">
    <meta property="og:url" content="{{ route('posts.show', $post) }}">
    <meta property="article:published_time" content="{{ $post->created_at->toIso8601String() }}">
@endpush

@section('container')
    @php
        $author = $post->author;
        $authorName = optional($author)->name ?? 'Anonim';
        $shareUrl = url()->current();
        $encodedUrl = rawurlencode($shareUrl);
        $encodedText = rawurlencode($post->title);
        $encodedShare = rawurlencode($post->title . ' — ' . $shareUrl);
    @endphp

    <div class="article-progress" aria-hidden="true"><span id="readingBar"></span></div>

    <article class="container py-4 py-lg-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-3">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('posts.index') }}">Artikel</a></li>
                        @if ($post->category)
                            <li class="breadcrumb-item">
                                <a href="{{ route('posts.index', ['category' => $post->category->slug]) }}">{{ $post->category->name }}</a>
                            </li>
                        @endif
                    </ol>
                </nav>

                <header class="text-center my-4">
                    @if ($post->category)
                        <a href="{{ route('posts.index', ['category' => $post->category->slug]) }}" class="category-chip mb-2">
                            {{ $post->category->name }}
                        </a>
                    @endif

                    <h1 class="article-title mb-3">{{ $post->title }}</h1>

                    <div class="article-meta justify-content-center">
                        @if ($author)
                            <a href="{{ route('posts.index', ['author' => $author->username]) }}" class="author-mini">
                                <span class="avatar-circle">{{ strtoupper(substr($authorName, 0, 1)) }}</span>
                                {{ $authorName }}
                            </a>
                        @else
                            <span class="author-mini">
                                <span class="avatar-circle">{{ strtoupper(substr($authorName, 0, 1)) }}</span>
                                {{ $authorName }}
                            </span>
                        @endif
                        <span class="dot">{{ $post->created_at->format('d M Y') }}</span>
                        <span class="dot">{{ $post->reading_time }} min baca</span>
                        <span class="dot">{{ number_format($post->views, 0, ',', '.') }} views</span>
                    </div>
                </header>
            </div>

            <div class="col-lg-10">
                <div class="article-cover mb-4 mb-lg-5">
                    @include('partials.post-cover', ['post' => $post])
                </div>
            </div>

            <div class="col-lg-8">
                <div class="article-body" data-reading-progress>
                    {!! $post->body !!}
                </div>

                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 border-top border-bottom py-3 my-4">
                    <span class="fw-semibold small text-secondary">
                        <i class="bi bi-share me-1"></i> Bagikan artikel ini
                    </span>
                    <div class="d-flex align-items-center gap-2">
                        <a href="https://twitter.com/intent/tweet?url={{ $encodedUrl }}&text={{ $encodedText }}"
                            class="share-btn" target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke X / Twitter" title="X / Twitter">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}"
                            class="share-btn" target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke Facebook" title="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $encodedUrl }}"
                            class="share-btn" target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke LinkedIn" title="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        <a href="https://wa.me/?text={{ $encodedShare }}"
                            class="share-btn" target="_blank" rel="noopener noreferrer" aria-label="Bagikan ke WhatsApp" title="WhatsApp">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                        <button type="button" class="share-btn" data-copy-link="{{ $shareUrl }}" aria-label="Salin tautan artikel" title="Salin tautan">
                            <i class="bi bi-link-45deg"></i>
                        </button>
                    </div>
                </div>

                <div class="author-box mb-4">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                        <span class="avatar-circle avatar-lg">{{ strtoupper(substr($authorName, 0, 1)) }}</span>
                        <div class="flex-grow-1">
                            <div class="small text-secondary text-uppercase fw-bold letter-spacing">Ditulis oleh</div>
                            <h2 class="h5 fw-bold mb-1">{{ $authorName }}</h2>
                            <p class="text-secondary small mb-2">
                                @if ($author && $author->username === config('site.author.username'))
                                    {{ config('site.author.bio') }}
                                @else
                                    Penulis di {{ config('site.name') }} yang berbagi catatan seputar teknologi dan pengalaman membangun produk web.
                                @endif
                            </p>
                            @if ($author)
                                <a href="{{ route('posts.index', ['author' => $author->username]) }}" class="small fw-semibold text-decoration-none">
                                    Lihat semua artikel {{ $authorName }} <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-between gap-2">
                    <a href="{{ route('posts.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-1"></i> Semua Artikel
                    </a>
                    @if ($post->category)
                        <a href="{{ route('posts.index', ['category' => $post->category->slug]) }}" class="btn btn-primary">
                            Artikel lain di {{ $post->category->name }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </article>

    @if ($relatedPosts->count())
        <section class="container pb-5">
            <div class="d-flex align-items-end justify-content-between gap-3 mb-4">
                <div>
                    <span class="section-eyebrow">Baca Juga</span>
                    <h2 class="section-title h3 mt-2 mb-0">Artikel Terkait</h2>
                </div>
                @if ($post->category)
                    <a href="{{ route('posts.index', ['category' => $post->category->slug]) }}" class="btn btn-sm btn-outline-primary text-nowrap">
                        Lihat semua
                    </a>
                @endif
            </div>
            <div class="row g-4">
                @foreach ($relatedPosts as $relatedPost)
                    <div class="col-md-6 col-lg-4">
                        @include('partials.post-card', ['post' => $relatedPost])
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
