@extends('dashboard.layouts.main')

@section('container')
    <div class="page-heading">
        <div>
            <h1>Detail Artikel</h1>
            <p>Pratinjau artikel Anda di dalam dashboard.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard.posts.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('posts.show', $post) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Blog
            </a>
            @can('update', $post)
                <a href="{{ route('dashboard.posts.edit', $post) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
            @endcan
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card">
                @if ($post->image)
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-100" style="max-height: 320px; object-fit: cover;">
                @endif
                <div class="admin-card-body p-4">
                    <span class="badge-soft mb-2">{{ optional($post->category)->name ?? 'Tanpa kategori' }}</span>
                    <h2 class="h3 fw-bold mb-2">{{ $post->title }}</h2>
                    <p class="text-secondary small mb-4">
                        Oleh {{ optional($post->author)->name ?? 'Anonim' }}
                        · {{ $post->created_at->format('d M Y H:i') }}
                        · {{ $post->reading_time }} min baca
                        · {{ number_format($post->views, 0, ',', '.') }} views
                    </p>
                    <div class="article-preview-body">
                        {!! $post->body !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h2>Informasi</h2>
                </div>
                <div class="admin-card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-5 text-secondary fw-normal">Slug</dt>
                        <dd class="col-7 text-break"><code>{{ $post->slug }}</code></dd>

                        <dt class="col-5 text-secondary fw-normal">Kategori</dt>
                        <dd class="col-7">{{ optional($post->category)->name ?? '-' }}</dd>

                        <dt class="col-5 text-secondary fw-normal">Penulis</dt>
                        <dd class="col-7">{{ optional($post->author)->name ?? 'Anonim' }}</dd>

                        <dt class="col-5 text-secondary fw-normal">Dibuat</dt>
                        <dd class="col-7">{{ $post->created_at->format('d M Y H:i') }}</dd>

                        <dt class="col-5 text-secondary fw-normal">Diperbarui</dt>
                        <dd class="col-7">{{ $post->updated_at->format('d M Y H:i') }}</dd>

                        <dt class="col-5 text-secondary fw-normal">Views</dt>
                        <dd class="col-7 mb-0">{{ number_format($post->views, 0, ',', '.') }}</dd>
                    </dl>
                </div>
            </div>

            @can('delete', $post)
                <div class="admin-card border-danger-subtle">
                    <div class="admin-card-header">
                        <h2 class="text-danger">Zona Berbahaya</h2>
                    </div>
                    <div class="admin-card-body">
                        <p class="small text-secondary">
                            Menghapus artikel bersifat permanen dan tidak dapat dikembalikan.
                        </p>
                        <form action="{{ route('dashboard.posts.destroy', $post) }}" method="POST"
                            data-confirm="Hapus artikel ini secara permanen?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                <i class="bi bi-trash me-1"></i> Hapus Artikel
                            </button>
                        </form>
                    </div>
                </div>
            @endcan
        </div>
    </div>
@endsection
