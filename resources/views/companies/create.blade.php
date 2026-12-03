@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Tambah Profil Perusahaan</div>

                <div class="card-body">
                    <form action="{{ route('companies.store') }}" method="POST">
                        @csrf
                        @include('companies._form', ['submitLabel' => 'Simpan'])
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
