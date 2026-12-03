@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="dashboard-title mb-1">{{ $internship->title }}</h1>
            <p class="dashboard-subtitle mb-0">{{ $internship->company->name ?? '-' }}</p>
        </div>

        <div class="d-flex gap-2">
            @can('update', $internship)
                <a href="{{ route('internships.edit', $internship) }}" class="btn btn-primary">
                    Edit Lowongan
                </a>
            @endcan
            <a href="{{ route('internships.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri: Detail Lowongan & Form Lamar --}}
        <div class="col-lg-8">
            <div class="glass-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Deskripsi Lowongan</span>
                    <span class="status-badge {{ $internship->status === 'open' ? 'status-open' : 'status-closed' }}">
                        {{ $internship->status }}
                    </span>
                </div>
                <div class="card-body">
                    {{-- Pil metadata lokasi, kategori, kuota, dan deadline --}}
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="meta-pill">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#2de2ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            {{ $internship->location }}
                        </span>

                        <span class="meta-pill">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#2de2ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path>
                                <line x1="7" y1="7" x2="7.01" y2="7"></line>
                            </svg>
                            {{ $internship->category->name ?? '-' }}
                        </span>

                        <span class="meta-pill">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#2de2ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                            </svg>
                            Kuota: {{ $internship->quota }} orang
                        </span>

                        <span class="meta-pill">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#2de2ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            Deadline: {{ $internship->deadline?->format('d M Y') }}
                        </span>
                    </div>

                    <p class="mb-0" style="white-space: pre-line; line-height: 1.7;">{{ $internship->description }}</p>
                </div>
            </div>

            {{-- Form lamar magang khusus untuk role mahasiswa (tetap dipertahankan) --}}
            @if (Auth::user()->role === 'mahasiswa')
                <div class="glass-card">
                    <div class="card-header">Lamar Lowongan Ini</div>
                    <div class="card-body">
                        @if ($existingApplication)
                            <div class="alert alert-info mb-0">
                                Anda sudah melamar ke lowongan ini dengan status
                                <strong class="text-capitalize">{{ $existingApplication->status }}</strong>.
                                <a href="{{ route('applications.show', $existingApplication) }}" class="alert-link">
                                    Lihat detail lamaran
                                </a>.
                            </div>
                        @elseif ($internship->status !== 'open' || $internship->deadline->lt(today()))
                            <div class="alert alert-warning mb-0">
                                Pendaftaran untuk lowongan ini sudah ditutup atau melewati batas waktu.
                            </div>
                        @else
                            <form action="{{ route('internships.applications.store', $internship) }}"
                                  method="POST"
                                  enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label for="cv" class="form-label">Unggah CV (PDF, maks 2 MB) <span class="text-danger">*</span></label>
                                    <input type="file"
                                           id="cv"
                                           name="cv"
                                           accept="application/pdf,.pdf"
                                           class="form-control @error('cv') is-invalid @enderror"
                                           required>
                                    @error('cv')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="cover_letter" class="form-label">Surat Lamaran (Cover Letter) <span class="text-danger">*</span></label>
                                    <textarea id="cover_letter"
                                              name="cover_letter"
                                              rows="4"
                                              class="form-control @error('cover_letter') is-invalid @enderror"
                                              minlength="20"
                                              required>{{ old('cover_letter') }}</textarea>
                                    <div class="form-text">Minimal 20 karakter. Jelaskan minat dan kesiapan Anda.</div>
                                    @error('cover_letter')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    Kirim Lamaran
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Ringkasan Perusahaan & Info Lowongan --}}
        <div class="col-lg-4">
            <div class="glass-card">
                <div class="card-header">Ringkasan Perusahaan</div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="small text-muted">Perusahaan</div>
                        <div class="fw-semibold">{{ $internship->company->name ?? '-' }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="small text-muted">Alamat</div>
                        <div>{{ $internship->company->address ?? '-' }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="small text-muted">Kategori</div>
                        <span class="meta-pill mt-1">{{ $internship->category->name ?? '-' }}</span>
                    </div>

                    <div>
                        <div class="small text-muted">Batas Pendaftaran</div>
                        <div class="fw-semibold">{{ $internship->deadline?->format('d M Y') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
