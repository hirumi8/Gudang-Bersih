<div class="row g-3">
    <div class="col-md-6">
        <label for="nama_alat" class="form-label">Nama alat <span class="required-mark">*</span></label>
        <input id="nama_alat" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat ?? '') }}" class="form-control @error('nama_alat') is-invalid @enderror" maxlength="120" required>
        @error('nama_alat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="jenis" class="form-label">Jenis alat <span class="required-mark">*</span></label>
        <input id="jenis" name="jenis" value="{{ old('jenis', $alat->jenis ?? '') }}" class="form-control @error('jenis') is-invalid @enderror" maxlength="100" placeholder="Contoh: alat pel, sapu, lap" required>
        @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="kondisi" class="form-label">Kondisi <span class="required-mark">*</span></label>
        <select id="kondisi" name="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
            <option value="">Pilih kondisi</option>
            @foreach (['Baik', 'Perlu Perbaikan', 'Rusak'] as $kondisi)
                <option value="{{ $kondisi }}" @selected(old('kondisi', $alat->kondisi ?? '') === $kondisi)>{{ $kondisi }}</option>
            @endforeach
        </select>
        @error('kondisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="lokasi_penyimpanan" class="form-label">Lokasi penyimpanan <span class="required-mark">*</span></label>
        <input id="lokasi_penyimpanan" name="lokasi_penyimpanan" value="{{ old('lokasi_penyimpanan', $alat->lokasi_penyimpanan ?? '') }}" class="form-control @error('lokasi_penyimpanan') is-invalid @enderror" maxlength="150" placeholder="Contoh: Gudang lantai 1" required>
        @error('lokasi_penyimpanan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="gambar" class="form-label">Gambar alat <span class="required-mark">{{ isset($alat) ? '' : '*' }}</span></label>
        <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('gambar') is-invalid @enderror" @required(!isset($alat))>
        <div class="form-text">Format JPG, PNG, atau WEBP. Maksimum 2 MB. {{ isset($alat) ? 'Kosongkan jika tidak ingin mengganti gambar.' : '' }}</div>
        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if (isset($alat) && $alat->gambar)
            <img src="{{ $alat->gambar_url }}" alt="Gambar {{ $alat->nama_alat }}" class="tool-form-preview rounded mt-3">
        @endif
    </div>
</div>
