@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Detail Perusahaan</span>
                    <div class="d-flex gap-2">
                        <a href="{{ route('companies.edit', $company) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>
                        <a href="{{ route('companies.index') }}" class="btn btn-secondary btn-sm">
                            Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <h5 class="card-title mb-3">{{ $company->name }}</h5>

                    <dl class="row mb-0">
                        <dt class="col-sm-3">Pemilik Akun</dt>
                        <dd class="col-sm-9">{{ $company->user->name ?? '-' }} ({{ $company->user->email ?? '-' }})</dd>

                        <dt class="col-sm-3">Alamat</dt>
                        <dd class="col-sm-9">{{ $company->address }}</dd>

                        <dt class="col-sm-3">Telepon</dt>
                        <dd class="col-sm-9">{{ $company->phone }}</dd>

                        <dt class="col-sm-3">Website</dt>
                        <dd class="col-sm-9">
                            @if ($company->website)
                                <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer">
                                    {{ $company->website }}
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </dd>

                        <dt class="col-sm-3">Deskripsi</dt>
                        <dd class="col-sm-9">{{ $company->description }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
