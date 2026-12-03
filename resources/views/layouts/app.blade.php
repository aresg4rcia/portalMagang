<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>InternHub</title>

    <!-- Fonts: Poppins -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="app-page">
    <div id="app">
        {{-- Navbar kaca dengan efek blur di atas latar gelap --}}
        <nav class="navbar navbar-expand-md navbar-dark app-navbar">
            <div class="container">
                <a class="navbar-brand" href="{{ Auth::check() ? route('home') : url('/') }}">
                    Intern<span class="brand-accent">Hub</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Menu Kiri Navbar sesuai Role Pengguna -->
                    <ul class="navbar-nav me-auto">
                        @auth
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">
                                    Dashboard
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('internships.*') ? 'active fw-semibold' : '' }}" href="{{ route('internships.index') }}">
                                    Lowongan
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('applications.*') ? 'active fw-semibold' : '' }}" href="{{ route('applications.index') }}">
                                    {{ Auth::user()->role === 'mahasiswa' ? 'Lamaran Saya' : 'Lamaran Masuk' }}
                                </a>
                            </li>

                            @if (Auth::user()->role === 'admin')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active fw-semibold' : '' }}" href="{{ route('categories.index') }}">
                                        Kategori
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('companies.*') ? 'active fw-semibold' : '' }}" href="{{ route('companies.index') }}">
                                        Perusahaan
                                    </a>
                                </li>
                            @elseif (Auth::user()->role === 'perusahaan')
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('companies.*') ? 'active fw-semibold' : '' }}" href="{{ route('companies.index') }}">
                                        Perusahaan
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>

                    <!-- Menu Kanan Navbar (Auth) -->
                    <ul class="navbar-nav ms-auto align-items-md-center">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            {{-- Nama pengguna, badge role, dan tombol keluar --}}
                            <li class="nav-item d-flex align-items-center gap-2">
                                <span class="app-user">
                                    <span class="app-user-name">{{ Auth::user()->name }}</span>
                                    <span class="badge app-role-badge text-capitalize">{{ Auth::user()->role }}</span>
                                </span>

                                {{-- Tombol logout menggunakan form POST dengan token CSRF --}}
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-light btn-sm app-logout-btn">
                                        Keluar
                                    </button>
                                </form>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            {{-- Flash message sukses/error dan ringkasan error validasi --}}
            <div class="container">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>Terjadi kesalahan input:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            @yield('content')
        </main>
    </div>
</body>
</html>
