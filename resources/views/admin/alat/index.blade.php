@extends('layouts.admin')

@section('title', 'Inventaris Alat')

@section('content')
<section class="content-card p-3 p-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <div>
            <h2 class="h6 fw-bold mb-1">Daftar inventaris alat kebersihan</h2>
            <p class="small text-secondary mb-0">Ada {{ $totalAlat }} alat dalam inventaris · {{ $jenisAlat }} jenis · {{ $perluPerhatian }} perlu perhatian</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.alat.pdf') }}" class="btn btn-outline-secondary btn-sm px-3"><i class="bi bi-download me-1"></i> Laporan PDF</a>
            <a href="{{ route('admin.alat.create') }}" class="btn btn-teal btn-sm px-3"><i class="bi bi-plus-lg me-1"></i> Tambah alat</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0" id="alat-table">
            <thead><tr><th>Nama alat</th><th>Jenis</th><th>Kondisi</th><th>Lokasi penyimpanan</th><th>Terakhir diperbarui</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @foreach ($alat as $item)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if ($item->gambar)
                                    <img src="{{ $item->gambar_url }}" alt="" class="tool-thumb">
                                @else
                                    <span class="tool-thumb tool-placeholder"><i class="bi bi-box-seam"></i></span>
                                @endif
                                <div><span class="fw-semibold">{{ $item->nama_alat }}</span><div class="small text-secondary">ID #{{ $item->id_alat }}</div></div>
                            </div>
                        </td>
                        <td>{{ $item->jenis }}</td>
                        <td><span class="badge rounded-pill {{ $item->kondisi === 'Baik' ? 'text-bg-success' : ($item->kondisi === 'Rusak' ? 'text-bg-danger' : 'text-bg-warning') }}">{{ $item->kondisi }}</span></td>
                        <td>{{ $item->lokasi_penyimpanan }}</td>
                        <td>{{ $item->updated_at->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('admin.alat.show', $item) }}" class="btn btn-sm btn-light" title="Lihat" aria-label="Lihat {{ $item->nama_alat }}"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.alat.edit', $item) }}" class="btn btn-sm btn-light text-success" title="Edit" aria-label="Edit {{ $item->nama_alat }}"><i class="bi bi-pencil-square"></i></a>
                                <form method="POST" action="{{ route('admin.alat.destroy', $item) }}" onsubmit="return confirm('Hapus data alat ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-light text-danger" title="Hapus" aria-label="Hapus {{ $item->nama_alat }}"><i class="bi bi-trash3"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#alat-table').DataTable({
            language: {
                search: 'Cari inventaris:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                infoEmpty: 'Belum ada data',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada alat yang terdaftar',
                paginate: { previous: '‹', next: '›' }
            },
            columnDefs: [{ orderable: false, targets: 5 }],
            order: []
        });
    });
</script>
@endpush
