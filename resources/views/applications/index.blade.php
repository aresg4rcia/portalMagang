@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Judul halaman menyesuaikan role pengguna --}}
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
        <div>
            <h1 class="dashboard-title mb-1">
                {{ Auth::user()->role === 'mahasiswa' ? 'Lamaran Saya' : 'Daftar Lamaran Masuk' }}
            </h1>
            <p class="dashboard-subtitle mb-0">
                @if (Auth::user()->role === 'mahasiswa')
                    Pantau status lamaran magang yang sudah Anda kirimkan.
                @elseif (Auth::user()->role === 'admin')
                    Tinjau seluruh lamaran magang yang masuk ke portal InternHub.
                @else
                    Tinjau lamaran mahasiswa untuk lowongan perusahaan Anda.
                @endif
            </p>
        </div>
    </div>

    <div class="glass-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover table-applications mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;">#</th>
                        @if (Auth::user()->role !== 'mahasiswa')
                            <th>Pelamar</th>
                        @endif
                        <th>Lowongan</th>
                        <th>Perusahaan</th>
                        <th>Status</th>
                        <th>Tanggal Lamar</th>
                        <th style="width: 190px;" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td>{{ $applications->firstItem() + $loop->index }}</td>
                            @if (Auth::user()->role !== 'mahasiswa')
                                <td>{{ $application->user->name ?? '-' }}</td>
                            @endif
                            <td class="fw-semibold">{{ $application->internship->title ?? '-' }}</td>
                            <td>{{ $application->internship->company->name ?? '-' }}</td>
                            <td>
                                <span class="status-badge status-{{ $application->status }}">
                                    {{ $application->status }}
                                </span>
                            </td>
                            <td>{{ $application->created_at?->format('d M Y') }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-wrap justify-content-end gap-1">
                                    <a href="{{ route('applications.show', $application) }}"
                                       class="btn btn-info btn-sm btn-icon"
                                       title="Detail lamaran">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                        <span>Detail</span>
                                    </a>

                                    @can('delete', $application)
                                        <form action="{{ route('applications.destroy', $application) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus/membatalkan lamaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm btn-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                                    <path d="M10 11v6"></path>
                                                    <path d="M14 11v6"></path>
                                                </svg>
                                                <span>{{ Auth::user()->role === 'mahasiswa' ? 'Batalkan' : 'Hapus' }}</span>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role !== 'mahasiswa' ? 7 : 6 }}">
                                <div class="empty-state">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <path d="M14 2v6h6"></path>
                                        <path d="M9 15h6"></path>
                                    </svg>
                                    <div class="empty-state-title">Belum ada data lamaran.</div>
                                    <div class="small">Lamaran yang masuk akan tampil di sini.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $applications->links() }}
    </div>
</div>
@endsection
