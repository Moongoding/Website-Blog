@extends('layouts.main')

@section('container')
    @php $author = config('site.author'); @endphp

    <section class="container py-4 py-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 text-center">
                <img src="{{ asset($author['avatar']) }}" alt="Foto {{ $author['name'] }}" class="about-avatar">
            </div>

            <div class="col-lg-7">
                <span class="section-eyebrow">Tentang Penulis</span>
                <h1 class="section-title display-6 mt-2 mb-2">{{ $author['name'] }}</h1>
                <p class="text-secondary fs-5 mb-4">Web Developer &amp; Pemilik {{ config('site.name') }}</p>

                <p class="mb-4" style="line-height: 1.85;">{{ $author['bio'] }}</p>

                <div class="d-flex flex-wrap gap-2 mb-4">
                    @foreach ($author['skills'] as $skill)
                        <span class="skill-badge">{{ $skill }}</span>
                    @endforeach
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ $author['github'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                        <i class="bi bi-github me-2"></i> GitHub
                    </a>
                    <a href="{{ $author['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary">
                        <i class="bi bi-linkedin me-2"></i> LinkedIn
                    </a>
                    <a href="mailto:{{ $author['email'] }}" class="btn btn-outline-primary">
                        <i class="bi bi-envelope me-2"></i> Email
                    </a>
                </div>
            </div>
        </div>

        <div class="toolbar-card mt-5 p-4 p-lg-5 text-center">
            <span class="section-eyebrow">Proyek Ini</span>
            <h2 class="section-title h3 mt-2 mb-3">Website-Blog: Blog &amp; CMS yang Dibangun dengan Laravel</h2>
            <p class="text-secondary mx-auto mb-4" style="max-width: 720px;">
                Aplikasi ini dibuat sebagai ruang belajar sekaligus portofolio: mencakup autentikasi, dashboard author,
                manajemen kategori untuk admin, pencarian dan filter artikel, upload gambar, slug otomatis, hingga
                halaman publik yang responsif dengan dukungan mode gelap.
            </p>
            <div class="d-flex justify-content-center flex-wrap gap-2">
                <a href="{{ route('posts.index') }}" class="btn btn-primary">
                    <i class="bi bi-journal-text me-2"></i> Baca Artikel
                </a>
                <a href="{{ $author['github'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary">
                    <i class="bi bi-code-slash me-2"></i> Lihat Source Code
                </a>
            </div>
        </div>
    </section>
@endsection
