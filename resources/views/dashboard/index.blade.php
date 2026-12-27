@extends('dashboard.layouts.main')

@section('container')
    <div class="page-heading">
        <div>
            <h1>Halo, {{ auth()->user()->name }} <span aria-hidden="true">👋</span></h1>
            <p>Berikut ringkasan aktivitas {{ auth()->user()->isAdmin() ? 'seluruh blog' : 'artikel Anda' }} hari ini.</p>
        </div>
        <a href="{{ route('dashboard.posts.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tulis Artikel
        </a>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
        @foreach ($stats as $stat)
            <div class="col">
                <div class="stat-card">
                    <span class="stat-icon tone-{{ $stat['tone'] }}"><i class="bi {{ $stat['icon'] }}"></i></span>
                    <div>
                        <div class="stat-value">{{ $stat['value'] }}</div>
                        <div class="stat-label">{{ $stat['label'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="admin-card h-100">
                <div class="admin-card-header">
                    <h2>Artikel Terbaru Saya</h2>
                    <a href="{{ route('dashboard.posts.index') }}" class="small fw-semibold text-decoration-none">
                        Kelola semua <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                @if ($recentPosts->count())
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Views</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentPosts as $post)
                                    <tr>
                                        <td style="min-width: 200px;">
                                            <a href="{{ route('dashboard.posts.show', $post) }}" class="table-title">{{ $post->title }}</a>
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
                                            <a href="{{ route('dashboard.posts.edit', $post) }}" class="action-btn edit" title="Edit artikel">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-journal-plus"></i>
                        <h3 class="h6 fw-bold text-body">Belum ada artikel</h3>
                        <p class="small mb-3">Mulai tulis artikel pertama Anda dan bagikan ke pembaca.</p>
                        <a href="{{ route('dashboard.posts.create') }}" class="btn btn-sm btn-primary">Tulis Artikel</a>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-xl-5">
            <div class="admin-card h-100">
                <div class="admin-card-header">
                    <h2>Artikel Terpopuler</h2>
                    <span class="badge-soft"><i class="bi bi-fire me-1"></i>Berdasarkan views</span>
                </div>

                @if ($popularPosts->count())
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Judul</th>
                                    <th class="text-end">Views</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($popularPosts as $post)
                                    <tr>
                                        <td class="fw-bold text-secondary">{{ $loop->iteration }}</td>
                                        <td style="min-width: 180px;">
                                            <a href="{{ route('posts.show', $post) }}" target="_blank" rel="noopener noreferrer" class="table-title">{{ $post->title }}</a>
                                            <div class="small text-secondary">{{ optional($post->author)->name ?? 'Anonim' }}</div>
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <span class="badge-soft">{{ number_format($post->views, 0, ',', '.') }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-bar-chart"></i>
                        <p class="mb-0">Belum ada data artikel.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
