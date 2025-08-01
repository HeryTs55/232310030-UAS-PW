@extends('layouts.app')

@section('content')
<h3>Edit Produk</h3>
<form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('produk.form', ['produk' => $produk])
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection
