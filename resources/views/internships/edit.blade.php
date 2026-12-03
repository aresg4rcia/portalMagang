@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Lowongan Magang</div>

                <div class="card-body">
                    <form action="{{ route('internships.update', $internship) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('internships._form', ['submitLabel' => 'Perbarui'])
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
