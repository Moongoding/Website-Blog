@extends('dashboard.layouts.main')

@section('container')
    <div class="page-heading">
        <div>
            <h1>{{ $title }}</h1>
            <p>Kelola artikel yang pernah Anda tulis: lihat, edit, atau hapus.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <form action="{{ route('dashboard.posts.index') }}" method="GET" class="d-flex gap-2">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm"
                    placeholder="Cari judul atau isi..." style="min-width: 210px;" aria-label="Cari artikel saya">
                <button class="btn btn-sm btn-outline-secondary" type="submit" aria-label="Cari">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <a href="{{ route('dashboard.posts.create') }}" class="btn btn-sm btn-primary text-nowrap">
                <i class="bi bi-plus-lg me-1"></i> Tulis Artikel
            </a>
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
                            <th>Views</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($posts as $post)
                            <tr>
                                <td class="small text-secondary">{{ $posts->firstItem() + $loop->index }}</td>
                                <td style="min-width: 240px;">
                                    <a href="{{ route('dashboard.posts.show', $post) }}" class="table-title">{{ $post->title }}</a>
                                    @if ($post->image)
                                        <span class="badge-soft ms-1"><i class="bi bi-image me-1"></i>Gambar</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($post->category)
                                        <span class="badge-soft">{{ $post->category->name }}</span>
                                    @else
                                        <span class="text-secondary small">-</span>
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
                                    <form action="{{ route('dashboard.posts.destroy', $post) }}" method="POST" class="d-inline"
                                        data-confirm="Hapus artikel ini? Tindakan ini tidak dapat dibatalkan.">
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
                <i class="bi bi-journal-x"></i>
                <h3 class="h6 fw-bold text-body">
                    {{ request('search') ? 'Artikel tidak ditemukan' : 'Belum ada artikel' }}
                </h3>
                <p class="small mb-3">
                    {{ request('search') ? 'Coba kata kunci lain atau tampilkan semua artikel.' : 'Mulai tulis artikel pertama Anda sekarang.' }}
                </p>
                @if (request('search'))
                    <a href="{{ route('dashboard.posts.index') }}" class="btn btn-sm btn-outline-primary">Tampilkan semua</a>
                @else
                    <a href="{{ route('dashboard.posts.create') }}" class="btn btn-sm btn-primary">Tulis Artikel</a>
                @endif
            </div>
        @endif
    </div>
@endsection
