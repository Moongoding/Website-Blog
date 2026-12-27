<!doctype html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', config('site.tagline'))">
    <meta name="author" content="{{ config('site.author.name') }}">
    <meta name="theme-color" content="#4f46e5">

    <title>@yield('title', isset($title) ? $title . ' — ' . config('site.name') : config('site.name'))</title>

    <script>
        (function() {
            try {
                var theme = localStorage.getItem('kmm-blog-theme');
                if (theme !== 'light' && theme !== 'dark') {
                    theme = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                }
                document.documentElement.setAttribute('data-bs-theme', theme);
            } catch (e) {}
        })();
    </script>

    <link rel="icon" href="{{ asset('img/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="{{ asset('template/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">

    @stack('meta')
</head>

<body>
    <a class="skip-link" href="#main-content">Lewati ke konten</a>

    @include('partials.navbar')

    <main id="main-content">
        @yield('container')
    </main>

    @include('partials.footer')

    <button type="button" class="btn-back-top" id="backToTop" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up"></i>
    </button>

    <script src="{{ asset('template/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>

</html>
