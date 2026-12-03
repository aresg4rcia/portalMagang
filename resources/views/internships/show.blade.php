@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Detail Lowongan Magang</span>
                    <div class="d-flex gap-2">
                        @can('update', $internship)
                            <a href="{{ route('internships.edit', $internship) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>
                        @endcan
                        <a href="{{ route('internships.index') }}" class="btn btn-secondary btn-sm">
                            Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title mb-1">{{ $internship->title }}</h5>
                            <div class="text-muted">{{ $internship->company->name ?? '-' }}</div>
                        </div>
                        <span class="badge {{ $internship->status === 'open' ? 'bg-success' : 'bg-secondary' }} text-capitalize">
                            {{ $internship->status }}
                        </span>
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-3">Kategori</dt>
                        <dd class="col-sm-9">{{ $internship->category->name ?? '-' }}</dd>

                        <dt class="col-sm-3">Lokasi</dt>
                        <dd class="col-sm-9">{{ $internship->location }}</dd>

                        <dt class="col-sm-3">Kuota</dt>
                        <dd class="col-sm-9">{{ $internship->quota }} orang</dd>

                        <dt class="col-sm-3">Batas Daftar</dt>
                        <dd class="col-sm-9">{{ $internship->deadline?->format('d M Y') }}</dd>

                        <dt class="col-sm-3">Deskripsi</dt>
                        <dd class="col-sm-9" style="white-space: pre-line;">{{ $internship->description }}</dd>
                    </dl>
                </div>
            </div>

            {{-- Form lamar magang khusus untuk role mahasiswa --}}
            @if (Auth::user()->role === 'mahasiswa')
                <div class="card mt-3">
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
    </div>
</div>
@endsection
