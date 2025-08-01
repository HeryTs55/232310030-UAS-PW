@extends('layouts.app')

@section('content')
<h3>Tambah Produk</h3>
<form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('produk.form')
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection
