@extends('layouts.admin')
@section('content')
<h4>Edit Data {{ $pasien->kode }}</h4>
<form action="{{ route('pasien.update', $pasien) }}" method="POST" enctype="multipart/form-data">
    @method('PUT')
    @include('pasien._form')
</form>
@endsection