<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'InternHub') }}</title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <div class="container auth-container">
        <div class="row align-items-center justify-content-center min-vh-100 py-4">
            {{-- Kolom Kiri: Kartu Form Autentikasi --}}
            <div class="col-12 col-md-9 col-lg-5">
                <div class="auth-card">
                    @yield('content')
                </div>
            </div>

            {{-- Kolom Kanan: Sisi Visual Dekoratif (disembunyikan di layar kecil) --}}
            <div class="d-none d-lg-flex col-lg-6 offset-lg-1 flex-column align-items-center justify-content-center text-center">
                <div class="auth-visual-orb mb-4">
                    {{-- Ikon SVG inline bertema magang / karier (briefcase) --}}
                    <svg xmlns="http://www.w3.org/2000/svg" width="110" height="110" viewBox="0 0 24 24" fill="none" stroke="#2de2ff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                        <path d="M2 13h20"></path>
                        <circle cx="12" cy="13" r="1.2" fill="#2de2ff"></circle>
                    </svg>
                </div>

                <h2 class="auth-tagline mb-2">Temukan magang impianmu</h2>
                <p class="auth-subtagline mb-0">
                    Portal magang kampus yang menghubungkan mahasiswa berbakat dengan perusahaan mitra terbaik.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
