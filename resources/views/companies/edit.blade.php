@extends('layouts.app')

@section('content')
<div class="container">
    <div class="form-glass-wrap">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h1 class="dashboard-title mb-1">Edit Profil Perusahaan</h1>
                <p class="dashboard-subtitle mb-0">Perbarui informasi profil perusahaan mitra.</p>
            </div>
            <a href="{{ route('companies.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="glass-card">
            <div class="card-body p-4">
                <form action="{{ route('companies.update', $company) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('companies._form', ['submitLabel' => 'Simpan'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
