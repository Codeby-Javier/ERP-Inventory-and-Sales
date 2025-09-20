@extends('layouts.app')

@section('content')
<div class="py-5 text-center" style="background:#f8f9fa">
  <div class="container">
    <h1 class="display-5">ERP Inventory & Sales</h1>
    <p class="lead">Aplikasi sederhana untuk mengelola produk, stok, dan penjualan.</p>
    <div class="d-flex justify-content-center">
      @guest
        <a href="{{ route('register') }}" class="btn btn-primary me-2">Daftar Sekarang</a>
        <a href="{{ route('login') }}" class="btn btn-outline-primary">Masuk</a>
      @else
        <a href="{{ route('dashboard') }}" class="btn btn-success">Masuk ke Dashboard</a>
      @endguest
    </div>
  </div>
</div>

<div class="container my-5">
  <div class="row">
    <div class="col-md-4">
      <h5>Manajemen Produk</h5>
      <p>Tambah, edit, dan pantau stok produk.</p>
    </div>
    <div class="col-md-4">
      <h5>Penjualan</h5>
      <p>Buat order, kurangi stok otomatis, dan catat riwayat.</p>
    </div>
    <div class="col-md-4">
      <h5>Laporan</h5>
      <p>Ringkasan penjualan dan stok rendah.</p>
    </div>
  </div>
</div>
@endsection
@section('footer')
<footer class="bg-dark text-white py-3 mt-5">
  <div class="container text-center">
    <small>Project Magang Tim 2</small>
  </div>
</footer>
@endsection