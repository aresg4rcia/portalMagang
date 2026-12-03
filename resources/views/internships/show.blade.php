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
        </div>
    </div>
</div>
@endsection
