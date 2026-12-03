@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Tambah Kategori</div>

                <div class="card-body">
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        @include('categories._form', ['submitLabel' => 'Simpan'])
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
