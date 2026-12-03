@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Sambutan sesuai pengguna yang sedang login --}}
    <header class="dashboard-hero mb-4">
        <h1 class="dashboard-title mb-1">Halo, {{ $user->name }}</h1>
        <p class="dashboard-subtitle mb-0">
            @if ($user->role === 'admin')
                Berikut ringkasan aktivitas portal magang InternHub hari ini.
            @elseif ($user->role === 'perusahaan')
                Kelola profil perusahaan, lowongan, dan lamaran masuk Anda.
            @else
                Temukan dan pantau peluang magang terbaik untuk Anda.
            @endif
        </p>
    </header>

    @if ($user->role === 'admin')
        {{-- Kartu statistik ringkasan data --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="glass-card stat-card h-100">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div class="stat-value">{{ $stats['users'] }}</div>
                    <div class="stat-label">Total User</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="glass-card stat-card h-100">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 21h18"></path>
                            <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"></path>
                            <path d="M9 7h6"></path>
                            <path d="M9 11h6"></path>
                            <path d="M9 15h6"></path>
                        </svg>
                    </div>
                    <div class="stat-value">{{ $stats['companies'] }}</div>
                    <div class="stat-label">Total Perusahaan</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="glass-card stat-card h-100">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                            <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                            <path d="M2 13h20"></path>
                        </svg>
                    </div>
                    <div class="stat-value">{{ $stats['internships'] }}</div>
                    <div class="stat-label">Total Lowongan</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="glass-card stat-card h-100">
                    <div class="stat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <path d="M14 2v6h6"></path>
                            <path d="M9 13h6"></path>
                            <path d="M9 17h6"></path>
                        </svg>
                    </div>
                    <div class="stat-value">{{ $stats['applications'] }}</div>
                    <div class="stat-label">Total Lamaran</div>
                </div>
            </div>
        </div>

        {{-- Tabel 5 lamaran terbaru --}}
        <div class="glass-card overflow-hidden">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
                <h2 class="h6 mb-0">5 Lamaran Terbaru</h2>
                <a href="{{ route('applications.index') }}" class="menu-cta">
                    Lihat semua
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Mahasiswa</th>
                            <th>Lowongan</th>
                            <th>Perusahaan</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($latestApplications as $application)
                            <tr>
                                <td>{{ $application->user->name ?? '-' }}</td>
                                <td>{{ $application->internship->title ?? '-' }}</td>
                                <td>{{ $application->internship->company->name ?? '-' }}</td>
                                <td>
                                    <span class="status-badge status-{{ $application->status }}">
                                        {{ $application->status }}
                                    </span>
                                </td>
                                <td>{{ $application->created_at?->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center app-empty py-4">
                                    Belum ada data lamaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @elseif ($user->role === 'perusahaan')
        {{-- Menu utama dashboard perusahaan --}}
        <div class="row g-3">
            <div class="col-md-4">
                <a href="{{ route('companies.index') }}" class="glass-card menu-card">
                    <div class="menu-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 21h18"></path>
                            <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"></path>
                            <path d="M9 7h6"></path>
                            <path d="M9 11h6"></path>
                            <path d="M9 15h6"></path>
                        </svg>
                    </div>
                    <h2 class="menu-title">Kelola Profil Perusahaan</h2>
                    <p class="menu-desc">Lengkapi data perusahaan agar mahasiswa mengenal profil dan budaya kerja Anda.</p>
                    <span class="menu-cta">
                        Buka menu
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </span>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('internships.index') }}" class="glass-card menu-card">
                    <div class="menu-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                            <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"></path>
                            <path d="M2 13h20"></path>
                        </svg>
                    </div>
                    <h2 class="menu-title">Lowongan Magang</h2>
                    <p class="menu-desc">Buat dan kelola lowongan magang yang Anda tawarkan kepada mahasiswa.</p>
                    <span class="menu-cta">
                        Buka menu
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </span>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('applications.index') }}" class="glass-card menu-card">
                    <div class="menu-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 12h-6l-2 3h-4l-2-3H2"></path>
                            <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                        </svg>
                    </div>
                    <h2 class="menu-title">Lamaran Masuk</h2>
                    <p class="menu-desc">Tinjau lamaran mahasiswa dan perbarui status seleksi magang.</p>
                    <span class="menu-cta">
                        Buka menu
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    @else
        {{-- Menu utama dashboard mahasiswa --}}
        <div class="row g-3">
            <div class="col-md-6">
                <a href="{{ route('internships.index') }}" class="glass-card menu-card">
                    <div class="menu-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="7"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </div>
                    <h2 class="menu-title">Cari Lowongan Magang</h2>
                    <p class="menu-desc">Telusuri lowongan dari perusahaan mitra dan temukan tempat magang yang cocok.</p>
                    <span class="menu-cta">
                        Buka menu
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </span>
                </a>
            </div>
            <div class="col-md-6">
                <a href="{{ route('applications.index') }}" class="glass-card menu-card">
                    <div class="menu-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <path d="M14 2v6h6"></path>
                            <path d="M9 13h6"></path>
                            <path d="M9 17h6"></path>
                        </svg>
                    </div>
                    <h2 class="menu-title">Lamaran Saya</h2>
                    <p class="menu-desc">Pantau status lamaran magang yang sudah Anda kirimkan.</p>
                    <span class="menu-cta">
                        Buka menu
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
