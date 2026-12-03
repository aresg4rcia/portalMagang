@extends('layouts.app')

@section('content')
@php
    // Label status untuk tampilan (bukan mengubah nilai status di database)
    $statusLabels = [
        'dikirim' => 'Dikirim',
        'diproses' => 'Diproses',
        'diterima' => 'Diterima',
        'ditolak' => 'Ditolak',
    ];
    $statusLabel = $statusLabels[$application->status] ?? ucfirst($application->status);
@endphp

<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="dashboard-title mb-1">Detail Lamaran</h1>
            <p class="dashboard-subtitle mb-0">Informasi lengkap lamaran magang dan status seleksinya.</p>
        </div>

        <a href="{{ route('applications.index') }}" class="btn btn-secondary btn-icon align-self-start align-self-md-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"></path>
                <path d="m12 19-7-7 7-7"></path>
            </svg>
            Kembali
        </a>
    </div>

    <div class="row g-4">
        {{-- Kolom Kiri: Detail lamaran --}}
        <div class="col-lg-8">
            <div class="glass-card">
                <div class="card-header">Detail Lamaran Magang</div>
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
                        <div>
                            <h2 class="detail-title mb-1">{{ $application->internship->title ?? '-' }}</h2>
                            <div class="text-muted">{{ $application->internship->company->name ?? '-' }}</div>
                        </div>
                        <span class="status-badge status-{{ $application->status }}">
                            {{ $statusLabel }}
                        </span>
                    </div>

                    <div class="detail-grid mb-4">
                        <div class="detail-item">
                            <span class="detail-label">Pelamar</span>
                            <span class="detail-value">{{ $application->user->name ?? '-' }}</span>
                            <span class="detail-sub">{{ $application->user->email ?? '-' }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Tanggal Lamar</span>
                            <span class="detail-value">{{ $application->created_at?->format('d M Y H:i') }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Lowongan</span>
                            <span class="detail-value">{{ $application->internship->title ?? '-' }}</span>
                        </div>

                        <div class="detail-item">
                            <span class="detail-label">Perusahaan</span>
                            <span class="detail-value">{{ $application->internship->company->name ?? '-' }}</span>
                        </div>
                    </div>

                    <h3 class="detail-section-title">Surat Lamaran</h3>
                    <div class="letter-box mb-4">{{ $application->cover_letter }}</div>

                    <a href="{{ route('applications.cv', $application) }}" class="btn btn-primary btn-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        Unduh CV (PDF)
                    </a>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Status, form ubah status, dan aksi hapus --}}
        <div class="col-lg-4">
            <div class="glass-card status-panel mb-4">
                <div class="card-header">Status Lamaran</div>
                <div class="card-body text-center">
                    <div class="status-orb status-orb-{{ $application->status }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <path d="M14 2v6h6"></path>
                            <path d="m9 15 2 2 4-4"></path>
                        </svg>
                    </div>

                    <div class="status-badge status-badge-lg status-{{ $application->status }}">
                        {{ $statusLabel }}
                    </div>

                    <p class="text-muted small mt-3 mb-0">
                        Status terakhir lamaran untuk lowongan
                        <strong>{{ $application->internship->title ?? '-' }}</strong>.
                    </p>
                </div>
            </div>

            {{-- Form ubah status khusus untuk perusahaan pemilik lowongan atau admin --}}
            @can('update', $application)
                <div class="glass-card mb-4">
                    <div class="card-header">Ubah Status Lamaran</div>
                    <div class="card-body">
                        <form action="{{ route('applications.update', $application) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="status" class="form-label">Status Baru</label>
                                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="diproses" {{ $application->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                    <option value="diterima" {{ $application->status === 'diterima' ? 'selected' : '' }}>Diterima</option>
                                    <option value="ditolak" {{ $application->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100 btn-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                    <polyline points="7 3 7 8 15 8"></polyline>
                                </svg>
                                Simpan Status
                            </button>
                        </form>
                    </div>
                </div>
            @endcan

            {{-- Tombol batalkan/hapus lamaran sesuai otorisasi policy --}}
            @can('delete', $application)
                <div class="glass-card">
                    <div class="card-header">
                        {{ Auth::user()->role === 'mahasiswa' ? 'Batalkan Lamaran' : 'Hapus Lamaran' }}
                    </div>
                    <div class="card-body">
                        <p class="text-muted small">
                            Tindakan ini akan menghapus data lamaran secara permanen dan tidak dapat dibatalkan.
                        </p>

                        <form action="{{ route('applications.destroy', $application) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus/membatalkan lamaran ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100 btn-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                    <path d="M10 11v6"></path>
                                    <path d="M14 11v6"></path>
                                </svg>
                                {{ Auth::user()->role === 'mahasiswa' ? 'Batalkan Lamaran' : 'Hapus Lamaran' }}
                            </button>
                        </form>
                    </div>
                </div>
            @endcan
        </div>
    </div>
</div>
@endsection
