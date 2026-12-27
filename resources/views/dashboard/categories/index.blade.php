@extends('dashboard.layouts.main')

@section('container')
    <div class="page-heading">
        <div>
            <h1>{{ $title }}</h1>
            <p>Kelola kategori artikel. Kategori yang masih memiliki artikel tidak dapat dihapus.</p>
        </div>
        <a href="{{ route('dashboard.categories.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    </div>

    <div class="admin-card">
        @if ($categories->count())
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Jumlah Artikel</th>
                            <th>Dibuat</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td class="small text-secondary">{{ $loop->iteration }}</td>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td><code class="small">{{ $category->slug }}</code></td>
                                <td>
                                    <a href="{{ route('posts.index', ['category' => $category->slug]) }}" target="_blank" rel="noopener noreferrer"
                                        class="badge-soft text-decoration-none">
                                        {{ $category->posts_count }} artikel
                                    </a>
                                </td>
                                <td class="small text-secondary text-nowrap">{{ $category->created_at->format('d M Y') }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('dashboard.categories.edit', $category) }}" class="action-btn edit" title="Edit kategori">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    @if ($category->posts_count > 0)
                                        <button type="button" class="action-btn delete" disabled
                                            title="Tidak dapat dihapus karena masih memiliki {{ $category->posts_count }} artikel">
                                            <i class="bi bi-lock"></i>
                                        </button>
                                    @else
                                        <form action="{{ route('dashboard.categories.destroy', $category) }}" method="POST" class="d-inline"
                                            data-confirm="Hapus kategori {{ $category->name }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete" title="Hapus kategori">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-tags"></i>
                <h3 class="h6 fw-bold text-body">Belum ada kategori</h3>
                <p class="small mb-3">Tambahkan kategori agar penulis dapat mengelompokkan artikelnya.</p>
                <a href="{{ route('dashboard.categories.create') }}" class="btn btn-sm btn-primary">Tambah Kategori</a>
            </div>
        @endif
    </div>
@endsection
