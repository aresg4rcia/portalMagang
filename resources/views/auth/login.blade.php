@extends('layouts.auth')

@section('content')
    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
        <p class="small mb-0 text-white-50">
            Selamat datang di <span class="auth-brand">InternHub</span>
        </p>
        <div class="text-end small">
            <span class="text-white-50 d-block">Belum punya akun?</span>
            <a href="{{ route('register') }}" class="auth-link">Daftar</a>
        </div>
    </div>

    <h1 class="auth-title mb-4">Masuk</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label auth-label">Email</label>
            <input id="email"
                   type="email"
                   class="form-control auth-input @error('email') is-invalid @enderror"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="nama@email.com"
                   required
                   autocomplete="email"
                   autofocus>

            @error('email')
                <span class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label auth-label">Password</label>
            <input id="password"
                   type="password"
                   class="form-control auth-input @error('password') is-invalid @enderror"
                   name="password"
                   placeholder="Masukkan password"
                   required
                   autocomplete="current-password">

            @error('password')
                <span class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input auth-check-input"
                       type="checkbox"
                       name="remember"
                       id="remember"
                       {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label small text-white-50" for="remember">
                    Ingat saya
                </label>
            </div>

            @if (Route::has('password.request'))
                <a class="auth-link small" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn auth-btn w-100">
            Masuk
        </button>
    </form>
@endsection
