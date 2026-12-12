<style>
    body { font-family: sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #333; padding: 6px; }
    h2 { text-align: center; }
</style>
<h2>Laporan Rekam Medis Pasien</h2>
<p>Dicetak: {{ now()->format('d-m-Y H:i') }}</p>
<table>
    <tr><th>ID</th><th>Gambar</th><th>Nama</th><th>Diagnosa</th><th>Dokter</th><th>Kunjungan</th></tr>
    @foreach($pasiens as $p)
    <tr>
        <td>{{ $p->kode }}</td>
        <td>
            @if(Storage::disk('public')->exists($p->gambar))
            <img width="60" src="data:{{ Storage::disk('public')->mimeType($p->gambar) }};base64,{{ base64_encode(Storage::disk('public')->get($p->gambar)) }}">
            @endif
        </td>
        <td>{{ $p->nama_pasien }}</td>
        <td>{{ $p->diagnosa }}</td>
        <td>{{ $p->dokter }}</td>
        <td>{{ $p->tanggal_kunjungan->format('d-m-Y') }}</td>
    </tr>
    @endforeach
</table>