@extends('dashboard.layouts.main')

@section('container')
    <div class="page-heading">
        <div>
            <h1>{{ $title }}</h1>
            <p>Tulis artikel baru dengan editor teks lengkap, gambar sampul, dan slug otomatis.</p>
        </div>
        <a href="{{ route('dashboard.posts.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if ($categories->isEmpty())
        <div class="alert alert-warning">
            Belum ada kategori. Minta administrator menambahkan kategori terlebih dahulu sebelum membuat artikel.
        </div>
    @endif

    @include('dashboard.posts._form', [
        'action' => route('dashboard.posts.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Artikel',
    ])
@endsection
