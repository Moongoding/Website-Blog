<footer class="site-footer">
    <div class="container py-4">
        <div class="row gy-3 align-items-center">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="brand-mark" style="width: 30px; height: 30px; font-size: .85rem;"><i class="bi bi-code-slash"></i></span>
                    <span class="fw-bold text-body">{{ config('site.name') }}</span>
                </div>
                <p class="mb-0">{{ config('site.tagline') }}</p>
            </div>
            <div class="col-md-4">
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('posts.index') }}">Artikel</a>
                    <a href="{{ route('categories.index') }}">Kategori</a>
                    <a href="{{ route('about') }}">Tentang</a>
                </div>
                <div class="d-flex gap-3 mt-2">
                    <a href="{{ config('site.author.github') }}" target="_blank" rel="noopener noreferrer">GitHub</a>
                    <a href="{{ config('site.author.linkedin') }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                </div>
            </div>
            <div class="col-md-3 text-md-end">
                <small>&copy; {{ date('Y') }} {{ config('site.author.name') }}. Dibangun dengan Laravel.</small>
            </div>
        </div>
    </div>
</footer>
