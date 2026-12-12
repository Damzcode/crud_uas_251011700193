@extends('layouts.admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0">Data Rekam Medis Pasien</h4>
        <small class="text-secondary">Kelola data kunjungan pasien</small>
    </div>
    <div>
        <a href="{{ route('pasien.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Data</a>
        <a href="{{ route('pasien.pdf') }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
    </div>
</div>

<div class="row g-3 mb-3">
    @foreach([
        ['Total Pasien', $pasiens->count(), 'bi-people-fill', 'primary'],
        ['Dokter', $pasiens->unique('dokter')->count(), 'bi-person-badge', 'success'],
        ['Jenis Diagnosa', $pasiens->unique('diagnosa')->count(), 'bi-clipboard2-pulse', 'danger'],
        ['Kunjungan Bulan Ini', $pasiens->filter(fn ($p) => $p->tanggal_kunjungan->isCurrentMonth())->count(), 'bi-calendar-check', 'warning'],
    ] as [$label, $angka, $ikon, $warna])
    <div class="col-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-secondary">{{ $label }}</small>
                    <h3 class="fw-bold mb-0">{{ $angka }}</h3>
                </div>
                <i class="bi {{ $ikon }} fs-1 text-{{ $warna }}"></i>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabel" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>ID Pasien</th><th>Gambar</th><th>Nama Pasien</th><th>Diagnosa</th>
                        <th>Dokter</th><th>Tanggal Kunjungan</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($pasiens as $p)
                    <tr>
                        <td><span class="badge bg-primary">{{ $p->kode }}</span></td>
                        <td>
                            <img src="{{ asset('storage/'.$p->gambar) }}" width="55" height="55"
                                 class="rounded-circle" style="object-fit:cover" alt="Foto {{ $p->nama_pasien }}">
                        </td>
                        <td class="fw-semibold">{{ $p->nama_pasien }}</td>
                        <td><span class="badge bg-danger-subtle text-danger-emphasis">{{ $p->diagnosa }}</span></td>
                        <td>{{ $p->dokter }}</td>
                        <td data-order="{{ $p->tanggal_kunjungan->format('Y-m-d') }}">
                            {{ $p->tanggal_kunjungan->format('d-m-Y') }}
                        </td>
                        <td class="text-nowrap">
                            <a href="{{ route('pasien.show', $p) }}" class="btn btn-sm btn-info" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('pasien.edit', $p) }}" class="btn btn-sm btn-success" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('pasien.destroy', $p) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
new DataTable('#tabel', {
    order: [],
    columnDefs: [{ targets: [1, 6], orderable: false, searchable: false }],
    language: {
        search: 'Cari:',
        lengthMenu: 'Tampilkan _MENU_ data',
        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
        infoEmpty: 'Tidak ada data',
        infoFiltered: '(disaring dari _MAX_ data)',
        zeroRecords: 'Data tidak ditemukan',
        emptyTable: 'Belum ada data'
    }
});
</script>
@endpush