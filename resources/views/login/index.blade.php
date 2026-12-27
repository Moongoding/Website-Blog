@extends('layouts.main')

@section('container')
    <section class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="auth-card">
                    <div class="text-center mb-4">
                        <span class="auth-icon mb-3"><i class="bi bi-box-arrow-in-right"></i></span>
                        <h1 class="h3 fw-bold mb-1">Selamat Datang Kembali</h1>
                        <p class="text-secondary mb-0">Masuk untuk mengelola artikel Anda di dashboard.</p>
                    </div>

                    @include('partials.alerts')

                    <form action="{{ route('login.attempt') }}" method="POST" autocomplete="on" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="nama@email.com" value="{{ old('email') }}" autofocus required>
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Masukkan password" required>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small" for="remember">Ingat saya</label>
                            </div>
                            <a href="{{ route('register') }}" class="small fw-semibold text-decoration-none">Belum punya akun?</a>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            Masuk <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </form>

                    <div class="demo-box mt-4">
                        <div class="fw-semibold text-body mb-1"><i class="bi bi-info-circle me-1"></i> Akun demo</div>
                        Admin: <code>{{ config('site.demo.admin.email') }}</code> / <code>{{ config('site.demo.admin.password') }}</code><br>
                        Author: <code>{{ config('site.demo.author.email') }}</code> / <code>{{ config('site.demo.author.password') }}</code>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
