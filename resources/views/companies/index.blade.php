@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="dashboard-title mb-1">
                {{ Auth::user()->role === 'admin' ? 'Perusahaan Mitra' : 'Profil Perusahaan Saya' }}
            </h1>
            <p class="dashboard-subtitle mb-0">
                {{ Auth::user()->role === 'admin' ? 'Kelola daftar perusahaan mitra yang terdaftar di InternHub.' : 'Kelola informasi profil perusahaan Anda sebelum membuka lowongan.' }}
            </p>
        </div>

        @if (Auth::user()->role === 'admin' || ! Auth::user()->company)
            <a href="{{ route('companies.create') }}" class="btn btn-primary">
                + Tambah Perusahaan
            </a>
        @endif
    </div>

    <div class="glass-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Nama Perusahaan</th>
                            <th>Telepon</th>
                            <th>Website</th>
                            @if (Auth::user()->role === 'admin')
                                <th>Pemilik Akun</th>
                            @endif
                            <th style="width: 240px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($companies as $company)
                            <tr>
                                <td>{{ $companies->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $company->name }}</td>
                                <td>{{ $company->phone }}</td>
                                <td>
                                    @if ($company->website)
                                        <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer">
                                            {{ $company->website }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                @if (Auth::user()->role === 'admin')
                                    <td>{{ $company->user->name ?? '-' }}</td>
                                @endif
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('companies.show', $company) }}" class="btn btn-info btn-sm btn-icon" title="Lihat">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                            <span>Lihat</span>
                                        </a>

                                        <a href="{{ route('companies.edit', $company) }}" class="btn btn-warning btn-sm btn-icon" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                                            </svg>
                                            <span>Edit</span>
                                        </a>

                                        {{-- Form hapus dengan metode DELETE dan konfirmasi --}}
                                        <form action="{{ route('companies.destroy', $company) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                                    <path d="M10 11v6"></path>
                                                    <path d="M14 11v6"></path>
                                                </svg>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->role === 'admin' ? 6 : 5 }}" class="text-center app-empty py-5">
                                    Belum ada data.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $companies->links() }}
    </div>
</div>
@endsection
