@extends('layouts.app')

@section('content')
<h3>Daftar Produk</h3>
<a href="{{ route('produk.create') }}" class="btn btn-success mb-2">+ Tambah Produk</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th><th>Jenis</th><th>Stok</th><th>Merk</th><th>Harga</th><th>Gambar</th><th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produks as $produk)
        <tr>
            <td>{{ $produk->nama }}</td>
            <td>{{ $produk->jenis }}</td>
            <td>{{ $produk->stok }}</td>
            <td>{{ $produk->merk }}</td>
            <td>Rp{{ number_format($produk->harga) }}</td>
            <td>
                @if($produk->gambar)
                    <img src="{{ asset('storage/' . $produk->gambar) }}" width="70">
                @endif
            </td>
            <td>
                <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('produk.destroy', $produk->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Hapus produk ini?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
