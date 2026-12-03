@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            {{ Auth::user()->role === 'admin' ? 'Daftar Perusahaan Mitra' : 'Profil Perusahaan Saya' }}
        </h4>

        @if (Auth::user()->role === 'admin' || ! Auth::user()->company)
            <a href="{{ route('companies.create') }}" class="btn btn-primary btn-sm">
                + Tambah Perusahaan
            </a>
        @endif
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Nama Perusahaan</th>
                            <th>Telepon</th>
                            <th>Website</th>
                            @if (Auth::user()->role === 'admin')
                                <th>Pemilik Akun</th>
                            @endif
                            <th style="width: 220px;" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($companies as $company)
                            <tr>
                                <td>{{ $companies->firstItem() + $loop->index }}</td>
                                <td>{{ $company->name }}</td>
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
                                    <a href="{{ route('companies.show', $company) }}" class="btn btn-info btn-sm text-white">
                                        Detail
                                    </a>
                                    <a href="{{ route('companies.edit', $company) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    {{-- Form hapus dengan metode DELETE dan konfirmasi --}}
                                    <form action="{{ route('companies.destroy', $company) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus perusahaan {{ $company->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ Auth::user()->role === 'admin' ? 6 : 5 }}" class="text-center text-muted py-4">
                                    Belum ada data perusahaan.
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
