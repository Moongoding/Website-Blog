@extends('layouts.main')

@section('title', 'Halaman Tidak Ditemukan — ' . config('site.name'))

@section('container')
    <section class="container py-5">
        <div class="toolbar-card text-center mx-auto py-5" style="max-width: 640px;">
            <div class="display-1 fw-bold gradient-text">404</div>
            <h1 class="h3 fw-bold mt-2 mb-2">Halaman Tidak Ditemukan</h1>
            <p class="text-secondary mb-4">Halaman atau artikel yang Anda cari mungkin sudah dipindahkan atau dihapus.</p>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <a href="{{ route('home') }}" class="btn btn-primary"><i class="bi bi-house me-2"></i>Kembali ke Home</a>
                <a href="{{ route('posts.index') }}" class="btn btn-outline-primary">Lihat Semua Artikel</a>
            </div>
        </div>
    </section>
@endsection
