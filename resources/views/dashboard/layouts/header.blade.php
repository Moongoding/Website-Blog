<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', isset($title) ? $title . ' — Dashboard ' . config('site.name') : 'Dashboard — ' . config('site.name'))</title>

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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="{{ asset('template/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>

<body class="admin-body">
    <div class="admin-shell">
        <header class="admin-topbar">
            <button type="button" class="admin-sidebar-toggle" id="sidebarToggle" aria-label="Buka atau tutup menu">
                <i class="bi bi-list"></i>
            </button>

            <a href="{{ route('dashboard') }}" class="admin-brand d-flex align-items-center gap-2 text-decoration-none">
                <span class="brand-mark"><i class="bi bi-code-slash"></i></span>
                <span class="d-none d-sm-inline">
                    {{ config('site.brand') }}<span class="text-primary">Blog</span>
                    <small class="text-secondary fw-normal ms-1">Dashboard</small>
                </span>
            </a>

            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                    class="btn btn-sm btn-outline-secondary d-none d-md-inline-flex align-items-center gap-1">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Situs
                </a>

                <button type="button" class="btn-icon" data-theme-toggle aria-label="Ganti tema">
                    <i class="bi bi-moon-stars" data-theme-icon></i>
                </button>

                <div class="dropdown">
                    <button class="btn btn-sm btn-light border dropdown-toggle d-flex align-items-center gap-2"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="avatar-circle">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li class="px-3 py-2">
                            <div class="fw-semibold">{{ auth()->user()->name }}</div>
                            <small class="text-secondary">
                                {{ '@' . auth()->user()->username }} · {{ auth()->user()->isAdmin() ? 'Administrator' : 'Author' }}
                            </small>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('home') }}">
                                <i class="bi bi-house me-2"></i>Halaman Utama
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('dashboard.posts.create') }}">
                                <i class="bi bi-plus-lg me-2"></i>Tulis Artikel
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>
