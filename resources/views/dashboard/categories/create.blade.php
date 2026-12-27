@extends('dashboard.layouts.main')

@section('container')
    <div class="page-heading">
        <div>
            <h1>{{ $title }}</h1>
            <p>Buat kategori baru untuk mengelompokkan artikel.</p>
        </div>
        <a href="{{ route('dashboard.categories.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @include('dashboard.categories._form', [
        'action' => route('dashboard.categories.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Kategori',
    ])
@endsection
