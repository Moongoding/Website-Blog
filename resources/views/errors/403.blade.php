@extends('layouts.main')

@section('title', 'Akses Ditolak — ' . config('site.name'))

@section('container')
    <section class="container py-5">
        <div class="toolbar-card text-center mx-auto py-5" style="max-width: 640px;">
            <div class="display-1 fw-bold gradient-text">403</div>
            <h1 class="h3 fw-bold mt-2 mb-2">Akses Ditolak</h1>
            <p class="text-secondary mb-4">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}</p>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <a href="{{ route('home') }}" class="btn btn-primary"><i class="bi bi-house me-2"></i>Kembali ke Home</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">Dashboard</a>
                @endauth
            </div>
        </div>
    </section>
@endsection
