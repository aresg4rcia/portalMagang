@extends('layouts.app')

@section('content')
<div class="container">
    <div class="form-glass-wrap">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h1 class="dashboard-title mb-1">Tambah Lowongan</h1>
                <p class="dashboard-subtitle mb-0">Publikasikan lowongan magang baru untuk mahasiswa.</p>
            </div>
            <a href="{{ route('internships.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="glass-card">
            <div class="card-body p-4">
                <form action="{{ route('internships.store') }}" method="POST">
                    @csrf
                    @include('internships._form', ['submitLabel' => 'Simpan'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
