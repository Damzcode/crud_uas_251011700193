@csrf
@foreach(['nama_pasien' => 'Nama Pasien', 'diagnosa' => 'Diagnosa', 'dokter' => 'Dokter'] as $field => $label)
<div class="mb-3">
    <label class="form-label">{{ $label }}</label>
    <input type="text" name="{{ $field }}" value="{{ old($field, $pasien->$field) }}"
           class="form-control @error($field) is-invalid @enderror">
    @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
@endforeach
<div class="mb-3">
    <label class="form-label">Tanggal Kunjungan</label>
    <input type="date" name="tanggal_kunjungan"
           value="{{ old('tanggal_kunjungan', $pasien->tanggal_kunjungan?->format('Y-m-d')) }}"
           class="form-control @error('tanggal_kunjungan') is-invalid @enderror">
    @error('tanggal_kunjungan')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label">Gambar (JPG/PNG, maks 2 MB)</label>
    <input type="file" name="gambar" accept=".jpg,.jpeg,.png"
           class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<button class="btn btn-primary">Simpan</button>
<a href="{{ route('pasien.index') }}" class="btn btn-light">Batal</a>