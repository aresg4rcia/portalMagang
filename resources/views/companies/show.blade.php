@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="dashboard-title mb-1">{{ $company->name }}</h1>
            <p class="dashboard-subtitle mb-0">Detail profil perusahaan mitra InternHub.</p>
        </div>

        <div class="d-flex gap-2">
            @can('update', $company)
                <a href="{{ route('companies.edit', $company) }}" class="btn btn-primary">
                    Edit Profil
                </a>
            @endcan
            <a href="{{ route('companies.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri: Deskripsi & Alamat Perusahaan --}}
        <div class="col-lg-8">
            <div class="glass-card h-100">
                <div class="card-header">Tentang Perusahaan</div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="meta-pill">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#2de2ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            {{ $company->address }}
                        </span>

                        <span class="meta-pill">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#2de2ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            {{ $company->phone }}
                        </span>
                    </div>

                    <p class="mb-0" style="white-space: pre-line; line-height: 1.7;">{{ $company->description }}</p>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Ringkasan Akun & Kontak --}}
        <div class="col-lg-4">
            <div class="glass-card">
                <div class="card-header">Informasi Kontak</div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="small text-muted">Pemilik Akun</div>
                        <div class="fw-semibold">{{ $company->user->name ?? '-' }}</div>
                        <div class="small text-muted">{{ $company->user->email ?? '-' }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="small text-muted">Telepon</div>
                        <div class="fw-semibold">{{ $company->phone }}</div>
                    </div>

                    <div>
                        <div class="small text-muted">Website</div>
                        @if ($company->website)
                            <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer" class="fw-semibold">
                                {{ $company->website }}
                            </a>
                        @else
                            <span class="text-muted">Belum dicantumkan</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
