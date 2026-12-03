@extends('layouts.app')

@section('content')
@php
    // Pemetaan warna badge Bootstrap untuk setiap status lamaran
    $statusBadges = [
        'dikirim' => 'bg-primary',
        'diproses' => 'bg-warning text-dark',
        'diterima' => 'bg-success',
        'ditolak' => 'bg-danger',
    ];
@endphp

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            {{ Auth::user()->role === 'mahasiswa' ? 'Lamaran Saya' : 'Daftar Lamaran Masuk' }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            @if (Auth::user()->role !== 'mahasiswa')
                                <th>Pelamar</th>
                            @endif
                            <th>Lowongan</th>
                            <th>Perusahaan</th>
                            <th>Status</th>
                            <th>Tanggal Lamar</th>
                            <th style="width: 180px;" class="text-end">Aksi</th>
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
                                    <span class="badge {{ $statusBadges[$application->status] ?? 'bg-secondary' }} text-capitalize">
                                        {{ $application->status }}
                                    </span>
                                </td>
                                <td>{{ $application->created_at?->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('applications.show', $application) }}" class="btn btn-info btn-sm text-white">
                                        Detail
                                    </a>

                                    @can('delete', $application)
                                        <form action="{{ route('applications.destroy', $application) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus/membatalkan lamaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                {{ Auth::user()->role === 'mahasiswa' ? 'Batalkan' : 'Hapus' }}
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->role !== 'mahasiswa' ? 7 : 6 }}" class="text-center text-muted py-4">
                                    Belum ada data lamaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $applications->links() }}
    </div>
</div>
@endsection
