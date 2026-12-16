@extends('layouts.admin')

@section('title', 'Detail Alat')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-end flex-wrap gap-3">
    <div>
        <a href="{{ route('admin.alat.index') }}" class="text-success text-decoration-none fw-semibold">← Kembali ke daftar</a>
        <h1 class="h2 fw-bold mt-3 mb-1">Detail alat</h1>
        <p class="text-secondary mb-0">ID inventaris #{{ $alat->id_alat }}</p>
    </div>
    <a href="{{ route('admin.alat.edit', $alat) }}" class="btn btn-success rounded-pill px-4">Edit data</a>
</div>
<section class="panel p-4 p-lg-5">
    <div class="row g-4 align-items-center">
        <div class="col-md-5">
            @if ($alat->gambar)
                <img src="{{ $alat->gambar_url }}" alt="{{ $alat->nama_alat }}" class="tool-detail-photo">
            @else
                <div class="rounded-4 d-grid place-items-center text-center" style="min-height:260px;background:#e9f4ed;font-size:88px" aria-hidden="true">🧹</div>
            @endif
        </div>
        <div class="col-md-7">
            <span class="badge rounded-pill text-bg-success-subtle text-success px-3 py-2 mb-3">{{ $alat->jenis }}</span>
            <h2 class="h3 fw-bold">{{ $alat->nama_alat }}</h2>
            <dl class="row mt-4 mb-0">
                <dt class="col-sm-5 py-2">ID Alat</dt><dd class="col-sm-7 py-2">#{{ $alat->id_alat }}</dd>
                <dt class="col-sm-5 py-2">Kondisi</dt><dd class="col-sm-7 py-2">{{ $alat->kondisi }}</dd>
                <dt class="col-sm-5 py-2">Lokasi penyimpanan</dt><dd class="col-sm-7 py-2">{{ $alat->lokasi_penyimpanan }}</dd>
                <dt class="col-sm-5 py-2">Terakhir diperbarui</dt><dd class="col-sm-7 py-2">{{ $alat->updated_at->format('d M Y, H:i') }}</dd>
            </dl>
        </div>
    </div>
</section>
@endsection
