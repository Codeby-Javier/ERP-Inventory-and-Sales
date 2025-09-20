@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Buat Order Baru</h3>

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        {{-- 1. Pilih Customer --}}
        <div class="mb-3">
            <label for="customer_id" class="form-label">Customer</label>
            <select class="form-select" name="customer_id" required>
                <option value="">-- Select Customer --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- 2. Tanggal Order (Anda sebelumnya sudah punya) --}}
        <div class="mb-3">
            <label class="form-label">Order Date</label>
            <input type="date" name="order_date" class="form-control" required value="{{ old('order_date', date('Y-m-d')) }}">
        </div>

        {{-- 3. Detail Produk (baru ditambahkan) --}}
        <div class="mb-2 fw-bold">Detail Produk</div>

        <div id="order-items">
            {{-- baris pertama --}}
            <div class="row mb-3 order-item align-items-end">
                <div class="col-md-5">
                    <label class="form-label">Produk</label>
                    <select class="form-select" name="products[]" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}"
                                data-stock="{{ $product->stock }}">
                                {{ $product->name }} (stok: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="quantities[]" class="form-control qty-input" min="1" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">Hapus</button>
                </div>
            </div>
        </div>

        {{-- 4. Tombol tambah baris --}}
        <button type="button" class="btn btn-secondary mb-3" id="add-item">+ Tambah Produk</button>

        {{-- 5. Submit --}}
        <div class="mb-3">
            <button type="submit" class="btn btn-success">Save Order</button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
    // clone baris baru
    document.getElementById('add-item').addEventListener('click', function() {
        let container = document.getElementById('order-items');
        let original  = container.querySelector('.order-item');
        let clone     = original.cloneNode(true);

        // kosongkan nilainya
        clone.querySelector('select').selectedIndex = 0;
        clone.querySelector('input').value = '';
        container.appendChild(clone);
    });

    // hapus baris
    function removeRow(btn) {
        btn.closest('.order-item').remove();
    }

    // validasi stok sebelum submit (opsional)
    document.querySelector('form').addEventListener('submit', function(e) {
        let rows = document.querySelectorAll('.order-item');
        for (let row of rows) {
            let prod   = row.querySelector('select');
            if (!prod.value) continue;
            let stock  = parseInt(prod.options[prod.selectedIndex].dataset.stock);
            qty = parseInt(row.querySelector('.qty-input').value);
            if (qty > stock) {
                alert('Jumlah melebihi stok tersedia!');
                e.preventDefault();
                return;
            }
        }
    });
</script>
@endsection