@extends('layouts.app')

@section('content')
<div class="container">
    <div class="form-glass-wrap">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h1 class="dashboard-title mb-1">Edit Kategori</h1>
                <p class="dashboard-subtitle mb-0">Perbarui nama kategori bidang magang yang sudah terdaftar.</p>
            </div>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="glass-card">
            <div class="card-body p-4">
                <form action="{{ route('categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('categories._form', ['submitLabel' => 'Simpan'])
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
