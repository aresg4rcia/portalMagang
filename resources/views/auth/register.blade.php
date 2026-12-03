@extends('layouts.auth')

@section('content')
    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
        <p class="small mb-0 text-white-50">
            Selamat datang di <span class="auth-brand">InternHub</span>
        </p>
        <div class="text-end small">
            <span class="text-white-50 d-block">Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="auth-link">Masuk</a>
        </div>
    </div>

    <h1 class="auth-title mb-4">Daftar</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label auth-label">Nama Lengkap</label>
            <input id="name"
                   type="text"
                   class="form-control auth-input @error('name') is-invalid @enderror"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Masukkan nama lengkap"
                   required
                   autocomplete="name"
                   autofocus>

            @error('name')
                <span class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label auth-label">Email</label>
            <input id="email"
                   type="email"
                   class="form-control auth-input @error('email') is-invalid @enderror"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="nama@email.com"
                   required
                   autocomplete="email">

            @error('email')
                <span class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        {{-- Pilihan role saat registrasi: hanya mahasiswa atau perusahaan --}}
        <div class="mb-3">
            <label for="role" class="form-label auth-label">Peran</label>
            <select id="role"
                    name="role"
                    class="form-select auth-input @error('role') is-invalid @enderror"
                    required>
                <option value="" disabled {{ old('role') ? '' : 'selected' }}>-- Pilih Peran --</option>
                <option value="mahasiswa" {{ old('role') === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                <option value="perusahaan" {{ old('role') === 'perusahaan' ? 'selected' : '' }}>Perusahaan</option>
            </select>

            @error('role')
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
                   placeholder="Minimal 8 karakter"
                   required
                   autocomplete="new-password">

            @error('password')
                <span class="invalid-feedback d-block" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password-confirm" class="form-label auth-label">Konfirmasi Password</label>
            <input id="password-confirm"
                   type="password"
                   class="form-control auth-input"
                   name="password_confirmation"
                   placeholder="Ulangi password"
                   required
                   autocomplete="new-password">
        </div>

        <button type="submit" class="btn auth-btn w-100">
            Daftar
        </button>
    </form>
@endsection
