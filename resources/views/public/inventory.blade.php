@extends('layouts.public')

@section('title', 'Inventaris Alat Kebersihan')

@push('head')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
    .home-toolbar { display:flex; justify-content:space-between; align-items:center; gap:18px; margin-bottom:22px; }
    .home-title { color:#394762; font-size:clamp(1.35rem,2vw,1.8rem); font-weight:720; margin:0; }
    .home-title-mark { color:#26bdae; font-size:24px; margin-right:8px; }
    .home-tools { display:flex; align-items:center; gap:20px; color:#28bdae; font-size:20px; }
    .home-panel { background:#fff; border:1px solid #e9edf0; border-radius:8px; box-shadow:0 4px 12px rgba(42,54,70,.09); overflow:hidden; }
    .home-tabs { display:flex; overflow:auto; border-bottom:1px solid #e9edf0; }
    .home-tabs a { min-width:140px; padding:15px 18px; text-align:center; color:#21aeb4; text-decoration:none; font-weight:650; white-space:nowrap; border-right:2px solid #f0f1f3; }
    .home-tabs a.active { color:#394762; box-shadow:inset 0 -3px #28bdae; }
    .home-panel-body { padding:24px 18px 10px; }
    .inventory-table thead th { background:#f4f5f7; color:#394762; font-size:13px; font-weight:700; border:0; white-space:nowrap; }
    .inventory-table tbody td { color:#53627b; font-size:14px; border-color:#f0f1f3; vertical-align:middle; }
    .inventory-image { width:40px; height:40px; object-fit:contain; border-radius:6px; background:#eef8f6; padding:3px; }
    .inventory-search { max-width:370px; }
    .inventory-search .form-control { border-color:#dce1e5; }
    .inventory-search .btn { background:#28bdae; color:#fff; border-color:#28bdae; }
    .home-summary { color:#394762; font-size:14px; font-weight:650; }
    .inventory-pagination { padding:16px 0 8px; }
    @media(max-width:700px) { .home-toolbar { align-items:flex-start; } .home-tools { gap:12px; } .home-tabs a { min-width:115px; padding:13px 10px; } }
</style>
@endpush

@section('content')
<section class="container py-4 py-lg-5">
    <header class="home-toolbar">
        <div><p class="text-secondary small mb-1">Gudang Bersih / Inventaris</p><h1 class="home-title"><i class="bi bi-chevron-left home-title-mark"></i>Inventaris Alat Kebersihan</h1></div>
        <div class="home-tools" aria-label="Navigasi cepat">
            <a href="{{ route('login') }}" class="text-decoration-none text-secondary fs-6"><i class="bi bi-person-circle me-1"></i><span class="d-none d-sm-inline">Admin</span></a>
        </div>
    </header>

    <div class="home-panel">
        <nav class="home-tabs" aria-label="Navigasi inventaris">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('inventaris') }}" class="active">Inventaris</a>
            <a href="{{ route('login') }}">Admin</a>
        </nav>
        <div class="home-panel-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <p class="home-summary mb-1">Terdapat {{ $totalAlat }} alat dalam inventaris</p>
                    <p class="small text-secondary mb-0">{{ $jenisAlat }} jenis perlengkapan · Diperbarui {{ now()->format('d M Y') }}</p>
                </div>
                <span class="badge rounded-pill px-3 py-2" style="background:#e8f7f5;color:#168f84">{{ $totalAlat }} item</span>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <form method="GET" action="{{ route('inventaris') }}" class="input-group input-group-sm inventory-search">
                    <input type="search" name="q" value="{{ $search }}" class="form-control" placeholder="Cari inventaris" aria-label="Cari inventaris">
                    <button class="btn" type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
                </form>
                <a href="{{ route('login') }}" class="btn btn-sm px-4" style="background:#28bdae;color:white"><i class="bi bi-box-arrow-in-right me-1"></i>Masuk admin</a>
            </div>

            @if ($alat->isEmpty())
                <div class="text-center py-5 text-secondary"><i class="bi bi-inboxes fs-1 d-block mb-2"></i>Belum ada alat yang terdaftar.</div>
            @else
                <div class="table-responsive" id="inventaris">
                    <table class="table inventory-table align-middle mb-0" id="inventory-table">
                        <thead><tr><th>Nama alat</th><th>Jenis</th><th>Kondisi</th><th>Lokasi penyimpanan</th><th>Terakhir diperbarui</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @foreach ($alat as $item)
                                <tr>
                                    <td><div class="d-flex align-items-center gap-2">
                                        @if ($item->gambar)<img class="inventory-image" src="{{ $item->gambar_url }}" alt="">
                                        @else <span class="inventory-image d-grid place-items-center"><i class="bi bi-box-seam"></i></span>@endif
                                        <div><span class="fw-semibold">{{ $item->nama_alat }}</span><div class="small text-secondary">ID #{{ $item->id_alat }}</div></div>
                                    </div></td>
                                    <td>{{ $item->jenis }}</td>
                                    <td><span class="badge rounded-pill {{ $item->kondisi === 'Baik' ? 'text-bg-success' : ($item->kondisi === 'Rusak' ? 'text-bg-danger' : 'text-bg-warning') }}">{{ $item->kondisi }}</span></td>
                                    <td>{{ $item->lokasi_penyimpanan }}</td>
                                    <td>{{ $item->updated_at->format('d M Y') }}</td>
                                    <td><a href="{{ route('alat.show', $item) }}" class="btn btn-sm btn-light text-success" aria-label="Lihat {{ $item->nama_alat }}">Detail <i class="bi bi-arrow-right"></i></a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($alat->isEmpty())
                    <p class="text-center text-secondary py-4 mb-0">Tidak ada alat yang cocok dengan pencarian.</p>
                @endif
                @if ($alat->hasPages())
                    <div class="inventory-pagination d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <small class="text-secondary">Menampilkan {{ $alat->firstItem() }}–{{ $alat->lastItem() }} dari {{ $alat->total() }} data</small>
                        {{ $alat->onEachSide(1)->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</section>
@endsection

