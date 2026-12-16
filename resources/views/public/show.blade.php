@extends('layouts.public')

@section('title', $alat->nama_alat)

@section('content')
<section class="container py-5">
    <a href="{{ route('inventaris') }}" class="text-success text-decoration-none fw-semibold">â† Kembali ke inventaris</a>
    <article class="row g-4 g-lg-5 mt-2 align-items-center">
        <div class="col-lg-6">
            @if ($alat->gambar)
                <img src="{{ $alat->gambar_url }}" alt="{{ $alat->nama_alat }}" class="tool-detail-photo shadow-sm">
            @else
                <div class="rounded-4 d-grid place-items-center text-center" style="min-height:360px;background:#e9f4ed;font-size:110px" aria-hidden="true">ðŸ§¹</div>
            @endif
        </div>
        <div class="col-lg-6">
            <span class="badge rounded-pill text-bg-success-subtle text-success px-3 py-2 mb-3">{{ $alat->jenis }}</span>
            <h1 class="display-5 fw-bold">{{ $alat->nama_alat }}</h1>
            <p class="text-secondary lead">Informasi alat kebersihan yang tercatat dalam inventaris kantor.</p>
            <div class="stat-card p-4 mt-4">
                <dl class="row mb-0">
                    <dt class="col-sm-5 py-2">ID Alat</dt><dd class="col-sm-7 py-2">#{{ $alat->id_alat }}</dd>
                    <dt class="col-sm-5 py-2">Jenis</dt><dd class="col-sm-7 py-2">{{ $alat->jenis }}</dd>
                    <dt class="col-sm-5 py-2">Kondisi</dt><dd class="col-sm-7 py-2">{{ $alat->kondisi }}</dd>
                    <dt class="col-sm-5 py-2">Lokasi penyimpanan</dt><dd class="col-sm-7 py-2">{{ $alat->lokasi_penyimpanan }}</dd>
                </dl>
            </div>
        </div>
    </article>
</section>
@endsection
