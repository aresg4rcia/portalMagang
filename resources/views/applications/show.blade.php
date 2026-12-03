@extends('layouts.app')

@section('content')
@php
    $statusBadges = [
        'dikirim' => 'bg-primary',
        'diproses' => 'bg-warning text-dark',
        'diterima' => 'bg-success',
        'ditolak' => 'bg-danger',
    ];
@endphp

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Detail Lamaran Magang</span>
                    <a href="{{ route('applications.index') }}" class="btn btn-secondary btn-sm">
                        Kembali
                    </a>
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title mb-1">{{ $application->internship->title ?? '-' }}</h5>
                            <div class="text-muted">{{ $application->internship->company->name ?? '-' }}</div>
                        </div>
                        <span class="badge {{ $statusBadges[$application->status] ?? 'bg-secondary' }} text-capitalize">
                            {{ $application->status }}
                        </span>
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-3">Pelamar</dt>
                        <dd class="col-sm-9">{{ $application->user->name ?? '-' }} ({{ $application->user->email ?? '-' }})</dd>

                        <dt class="col-sm-3">Tanggal Lamar</dt>
                        <dd class="col-sm-9">{{ $application->created_at?->format('d M Y H:i') }}</dd>

                        <dt class="col-sm-3">File CV</dt>
                        <dd class="col-sm-9">
                            <a href="{{ route('applications.cv', $application) }}" class="btn btn-outline-primary btn-sm">
                                Unduh CV (PDF)
                            </a>
                        </dd>

                        <dt class="col-sm-3">Surat Lamaran</dt>
                        <dd class="col-sm-9" style="white-space: pre-line;">{{ $application->cover_letter }}</dd>
                    </dl>
                </div>
            </div>

            {{-- Form ubah status khusus untuk perusahaan pemilik lowongan atau admin --}}
            @can('update', $application)
                <div class="card mb-3">
                    <div class="card-header">Ubah Status Lamaran</div>
                    <div class="card-body">
                        <form action="{{ route('applications.update', $application) }}" method="POST" class="row g-2 align-items-end">
                            @csrf
                            @method('PUT')

                            <div class="col-md-8">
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

                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">Simpan Status</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endcan

            {{-- Tombol batalkan/hapus lamaran sesuai otorisasi policy --}}
            @can('delete', $application)
                <form action="{{ route('applications.destroy', $application) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus/membatalkan lamaran ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        {{ Auth::user()->role === 'mahasiswa' ? 'Batalkan Lamaran' : 'Hapus Lamaran' }}
                    </button>
                </form>
            @endcan
        </div>
    </div>
</div>
@endsection
