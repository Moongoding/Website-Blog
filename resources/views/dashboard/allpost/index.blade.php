@extends('dashboard.layouts.main')

@section('container')
    <div class="page-heading">
        <div>
            <h1>{{ $title }}</h1>
            <p>Kelola seluruh artikel dari semua penulis. Gunakan filter untuk mempersempit hasil.</p>
        </div>
        <a href="{{ route('dashboard.posts.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tulis Artikel
        </a>
    </div>

    <div class="admin-card mb-4">
        <div class="admin-card-body">
            <form method="GET" action="{{ route('dashboard.allposts.index') }}" class="row g-2 align-items-end">
                <div class="col-lg-4">
                    <label for="search" class="form-label">Cari</label>
                    <input type="search" id="search" name="search" value="{{ request('search') }}" class="form-control"
                        placeholder="Judul atau isi artikel...">
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label for="filterCategory" class="form-label">Kategori</label>
                    <select id="filterCategory" name="category" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->posts_count }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label for="filterAuthor" class="form-label">Penulis</label>
                    <select id="filterAuthor" name="author" class="form-select">
                        <option value="">Semua Penulis</option>
                        @foreach ($authors as $author)
                            <option value="{{ $author->username }}" {{ request('author') === $author->username ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    @if (request()->filled('search') || request()->filled('category') || request()->filled('author'))
                        <a href="{{ route('dashboard.allposts.index') }}" class="btn btn-outline-secondary" title="Reset filter">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="admin-card">
        @if ($posts->count())
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Views</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($posts as $post)
                            <tr>
                                <td class="small text-secondary">{{ $posts->firstItem() + $loop->index }}</td>
                                <td style="min-width: 230px;">
                                    <a href="{{ route('dashboard.posts.show', $post) }}" class="table-title">{{ $post->title }}</a>
                                </td>
                                <td>
                                    @if ($post->category)
                                        <span class="badge-soft">{{ $post->category->name }}</span>
                                    @else
                                        <span class="text-secondary small">-</span>
                                    @endif
                                </td>
                                <td class="small">
                                    @if ($post->author)
                                        <a href="{{ route('posts.index', ['author' => $post->author->username]) }}" target="_blank" rel="noopener noreferrer"
                                            class="text-decoration-none fw-semibold">
                                            {{ $post->author->name }}
                                        </a>
                                    @else
                                        <span class="text-secondary">Anonim</span>
                                    @endif
                                </td>
                                <td class="small">{{ number_format($post->views, 0, ',', '.') }}</td>
                                <td class="small text-secondary text-nowrap">{{ $post->created_at->format('d M Y') }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('posts.show', $post) }}" target="_blank" rel="noopener noreferrer"
                                        class="action-btn view" title="Lihat di blog">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('dashboard.posts.edit', $post) }}" class="action-btn edit" title="Edit artikel">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('dashboard.allposts.destroy', $post) }}" method="POST" class="d-inline"
                                        data-confirm="Hapus artikel &quot;{{ $post->title }}&quot;? Tindakan ini tidak dapat dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn delete" title="Hapus artikel">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top">
                {{ $posts->links('partials.pagination') }}
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h3 class="h6 fw-bold text-body">Tidak ada artikel yang cocok</h3>
                <p class="small mb-3">Ubah atau reset filter untuk melihat artikel lainnya.</p>
                <a href="{{ route('dashboard.allposts.index') }}" class="btn btn-sm btn-outline-primary">Reset filter</a>
            </div>
        @endif
    </div>
@endsection
