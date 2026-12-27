@include('dashboard.layouts.header')
@include('dashboard.layouts.sidebar')

<main class="admin-main">
    <div class="admin-content">
        @include('partials.alerts')
        @yield('container')
    </div>

    <footer class="admin-footer">
        <span>&copy; {{ date('Y') }} {{ config('site.name') }} — {{ config('site.author.name') }}</span>
        <span>Dashboard · Laravel {{ app()->version() }}</span>
    </footer>
</main>

@include('dashboard.layouts.footer')
