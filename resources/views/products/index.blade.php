@extends('layouts.app')
@section('title','Daftar Produk')
@section('content')
<div class="d-flex justify-content-between mb-3">
  <h3>Daftar Produk</h3>
  <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah Produk</a>
</div>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>#</th>
      <th>Nama</th>
      <th>Kategori</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($products as $p)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $p->name }}</td>
      <td>{{ $p->category?->name }}</td>
      <td>{{ number_format($p->price,0,',','.') }}</td>
      <td>{{ $p->stock }}</td>
      <td>
        <a href="{{ route('products.edit',$p) }}" class="btn btn-sm btn-warning">Edit</a>
        <form action="{{ route('products.destroy',$p) }}" method="POST" style="display:inline;">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
