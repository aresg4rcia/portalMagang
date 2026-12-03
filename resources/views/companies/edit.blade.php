@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Profil Perusahaan</div>

                <div class="card-body">
                    <form action="{{ route('companies.update', $company) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('companies._form', ['submitLabel' => 'Perbarui'])
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
