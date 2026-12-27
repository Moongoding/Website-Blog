@extends('dashboard.layouts.main')

@section('container')
    <div class="page-heading">
        <div>
            <h1>{{ $title }}</h1>
            <p>Perbarui konten artikel, kategori, atau gambar sampul.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('posts.show', $post) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Blog
            </a>
            <a href="{{ route('dashboard.posts.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    @include('dashboard.posts._form', [
        'post' => $post,
        'action' => route('dashboard.posts.update', $post),
        'method' => 'PUT',
        'submitLabel' => 'Perbarui Artikel',
    ])
@endsection
