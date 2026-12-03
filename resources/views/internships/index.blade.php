@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Daftar Lowongan Magang</h4>

        @can('create', App\Models\Internship::class)
            <a href="{{ route('internships.create') }}" class="btn btn-primary btn-sm">
                + Tambah Lowongan
            </a>
        @endcan
    </div>

    {{-- Form pencarian judul dan filter kategori melalui query string --}}
    <form action="{{ route('internships.index') }}" method="GET" class="card card-body mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-5">
                <label for="search" class="form-label small mb-1">Cari Judul Lowongan</label>
                <input type="text"
                       id="search"
                       name="search"
                       class="form-control"
                       placeholder="Contoh: Backend Developer"
                       value="{{ request('search') }}">
            </div>

            <div class="col-md-4">
                <label for="category_id" class="form-label small mb-1">Filter Kategori</label>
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
                <button type="submit" class="btn btn-primary flex-grow-1">Cari</button>
                <a href="{{ route('internships.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Judul Lowongan</th>
                            <th>Perusahaan</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Deadline</th>
                            <th>Kuota</th>
                            <th>Status</th>
                            <th style="width: 210px;" class="text-end">Aksi</th>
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
                                    <span class="badge {{ $internship->status === 'open' ? 'bg-success' : 'bg-secondary' }} text-capitalize">
                                        {{ $internship->status }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('internships.show', $internship) }}" class="btn btn-info btn-sm text-white">
                                        Detail
                                    </a>

                                    @can('update', $internship)
                                        <a href="{{ route('internships.edit', $internship) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>
                                    @endcan

                                    @can('delete', $internship)
                                        <form action="{{ route('internships.destroy', $internship) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus lowongan {{ $internship->title }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada lowongan magang yang sesuai.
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
