@extends('layouts.admin')

@section('content')

<div class="container">

    <h3>Import Data Peminjaman</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <input type="file" name="file" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">
            Import Excel
        </button>

    </form>

</div>

@endsection
