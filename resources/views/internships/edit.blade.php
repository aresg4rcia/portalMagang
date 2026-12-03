@extends('layouts.app')

@section('content')
<div class="container">
    <div class="form-glass-wrap">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h1 class="dashboard-title mb-1">Edit Lowongan</h1>
                <p class="dashboard-subtitle mb-0">Perbarui detail atau status lowongan magang.</p>
            </div>
            <a href="{{ route('internships.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="glass-card">
            <div class="card-body p-4">
                <form action="{{ route('internships.update', $internship) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('internships._form', ['submitLabel' => 'Simpan'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
