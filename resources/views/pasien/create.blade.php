@extends('layouts.admin')
@section('content')
<h4>Tambah Data Pasien</h4>
<form action="{{ route('pasien.store') }}" method="POST" enctype="multipart/form-data">
    @include('pasien._form')
</form>
@endsection