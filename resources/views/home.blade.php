@extends('layouts.app')

@section('content')
<div class="container">
    @if ($user->role === 'admin')
        <h4 class="mb-3">Dashboard Admin</h4>

        {{-- Kartu statistik ringkasan data --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted small">Total User</div>
                        <div class="fs-3 fw-bold">{{ $stats['users'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted small">Total Perusahaan</div>
                        <div class="fs-3 fw-bold">{{ $stats['companies'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted small">Total Lowongan</div>
                        <div class="fs-3 fw-bold">{{ $stats['internships'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-muted small">Total Lamaran</div>
                        <div class="fs-3 fw-bold">{{ $stats['applications'] }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel 5 lamaran terbaru --}}
        <div class="card">
            <div class="card-header">5 Lamaran Terbaru</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0 align-middle">
                        <thead class="table-light">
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
                                        <span class="badge bg-secondary text-capitalize">
                                            {{ $application->status }}
                                        </span>
                                    </td>
                                    <td>{{ $application->created_at?->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada data lamaran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif ($user->role === 'perusahaan')
        <div class="card">
            <div class="card-header">Dashboard Perusahaan</div>
            <div class="card-body">
                <h5 class="card-title">Selamat datang, {{ $user->name }}!</h5>
                <p class="card-text">
                    Anda login sebagai <strong>Perusahaan</strong>. Silakan lengkapi atau kelola profil perusahaan Anda sebelum membuka lowongan magang.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('companies.index') }}" class="btn btn-primary">
                        Kelola Profil Perusahaan
                    </a>
                    <a href="{{ route('internships.index') }}" class="btn btn-outline-primary">
                        Lowongan Magang
                    </a>
                    <a href="{{ route('applications.index') }}" class="btn btn-outline-secondary">
                        Lamaran Masuk
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-header">Dashboard Mahasiswa</div>
            <div class="card-body">
                <h5 class="card-title">Selamat datang, {{ $user->name }}!</h5>
                <p class="card-text">
                    Anda login sebagai <strong>Mahasiswa</strong> di portal magang kampus InternHub.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('internships.index') }}" class="btn btn-primary">
                        Cari Lowongan Magang
                    </a>
                    <a href="{{ route('applications.index') }}" class="btn btn-outline-secondary">
                        Lamaran Saya
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
