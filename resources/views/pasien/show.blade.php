@extends('layouts.admin')
@section('content')
<div class="card" style="max-width:500px">
    <img src="{{ asset('storage/'.$pasien->gambar) }}" class="card-img-top" alt="foto">
    <div class="card-body">
        <h5>{{ $pasien->kode }} - {{ $pasien->nama_pasien }}</h5>
        <p>Diagnosa: {{ $pasien->diagnosa }}<br>
           Dokter: {{ $pasien->dokter }}<br>
           Kunjungan: {{ $pasien->tanggal_kunjungan->format('d-m-Y') }}</p>
        <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection