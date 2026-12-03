@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="dashboard-title mb-1">Lowongan Magang</h1>
            <p class="dashboard-subtitle mb-0">Temukan atau kelola daftar lowongan magang yang tersedia di InternHub.</p>
        </div>

        @can('create', App\Models\Internship::class)
            <a href="{{ route('internships.create') }}" class="btn btn-primary">
                + Tambah Lowongan
            </a>
        @endcan
    </div>

    {{-- Form pencarian judul dan filter kategori satu baris di dalam kartu glass --}}
    <form action="{{ route('internships.index') }}" method="GET" class="glass-card mb-4">
        <div class="card-body">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <input type="text"
                           id="search"
                           name="search"
                           class="form-control"
                           placeholder="Cari judul lowongan (mis. Backend Developer)..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-4">
                    <select id="category_id" name="category_id" class="form-select">
                        <option value="">-- Semua Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Cari</button>
                    <a href="{{ route('internships.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </div>
    </form>

    <div class="glass-card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Judul Lowongan</th>
                            <th>Perusahaan</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Deadline</th>
                            <th>Kuota</th>
                            <th>Status</th>
                            <th style="width: 240px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($internships as $internship)
                            <tr>
                                <td class="fw-semibold">{{ $internship->title }}</td>
                                <td>{{ $internship->company->name ?? '-' }}</td>
                                <td>{{ $internship->category->name ?? '-' }}</td>
                                <td>{{ $internship->location }}</td>
                                <td>{{ $internship->deadline?->format('d M Y') }}</td>
                                <td>{{ $internship->quota }}</td>
                                <td>
                                    <span class="status-badge {{ $internship->status === 'open' ? 'status-open' : 'status-closed' }}">
                                        {{ $internship->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('internships.show', $internship) }}" class="btn btn-info btn-sm btn-icon" title="Lihat">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                                <circle cx="12" cy="12" r="3"></circle>
                                            </svg>
                                            <span>Lihat</span>
                                        </a>

                                        @can('update', $internship)
                                            <a href="{{ route('internships.edit', $internship) }}" class="btn btn-warning btn-sm btn-icon" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M12 20h9"></path>
                                                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"></path>
                                                </svg>
                                                <span>Edit</span>
                                            </a>
                                        @endcan

                                        @can('delete', $internship)
                                            <form action="{{ route('internships.destroy', $internship) }}"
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
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center app-empty py-5">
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
        {{ $internships->links() }}
    </div>
</div>
@endsection
