@extends('layouts.admin')

@section('title', 'Edit Alat')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.alat.index') }}" class="text-success text-decoration-none fw-semibold">← Kembali ke daftar</a>
    <h1 class="h2 fw-bold mt-3 mb-1">Edit {{ $alat->nama_alat }}</h1>
    <p class="text-secondary mb-0">Perbarui data alat kebersihan kantor.</p>
</div>
<section class="panel p-4 p-lg-5">
    <form method="POST" action="{{ route('admin.alat.update', $alat) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.alat._form')
        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-success rounded-pill px-4">Simpan perubahan</button>
            <a href="{{ route('admin.alat.index') }}" class="btn btn-light rounded-pill px-4">Batal</a>
        </div>
    </form>
</section>
@endsection
