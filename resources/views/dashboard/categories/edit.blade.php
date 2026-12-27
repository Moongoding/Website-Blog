@extends('dashboard.layouts.main')

@section('container')
    <div class="page-heading">
        <div>
            <h1>{{ $title }}</h1>
            <p>Perbarui nama atau slug kategori.</p>
        </div>
        <a href="{{ route('dashboard.categories.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @include('dashboard.categories._form', [
        'category' => $category,
        'action' => route('dashboard.categories.update', $category),
        'method' => 'PUT',
        'submitLabel' => 'Perbarui Kategori',
    ])
@endsection
