@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Orders</h1>
    <a href="{{ route('orders.create') }}" class="btn btn-primary mb-3">Add Order</a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer->name ?? '-' }}</td>

                    {{-- Daftar item --}}
                    <td>
                        @if($order->items->isNotEmpty())
                            <ul class="mb-0">
                                @foreach($order->items as $item)
                                    <li>
                                        {{ $item->product->name ?? '[Produk dihapus]' }}
                                        (x{{ $item->quantity }})
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <span class="text-muted">- no item -</span>
                        @endif
                    </td>

                    <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>

                    {{-- Kolom Status + Form ganti status --}}
                    <td>
                        <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="Menunggu Pembayaran" {{ $order->status == 'Menunggu Pembayaran' ? 'selected' : '' }}>
                                    Menunggu Pembayaran
                                </option>
                                <option value="Sudah Dibayar" {{ $order->status == 'Sudah Dibayar' ? 'selected' : '' }}>
                                    Sudah Dibayar
                                </option>
                                <option value="Dibatalkan" {{ $order->status == 'Dibatalkan' ? 'selected' : '' }}>
                                    Dibatalkan
                                </option>
                            </select>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection