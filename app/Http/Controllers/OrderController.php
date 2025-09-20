<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /* ----------  1. INDEX ---------- */
    public function index()
    {
        $orders = Order::with('customer')->latest()->get();
        return view('orders.index', compact('orders'));
    }

    /* ----------  2. CREATE ---------- */
    public function create()
    {
        $customers = User::all();
        $products  = Product::all();
        return view('orders.create', compact('customers', 'products'));
    }

    /* ----------  3. STORE ---------- */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:users,id',
            'order_date'  => 'required|date',
            'products'    => 'required|array|min:1',
            'products.*'  => 'exists:products,id',
            'quantities'  => 'required|array|min:1',
            'quantities.*'=> 'integer|min:1',
        ]);

        // 1. Buat order dulu (status default Menunggu Pembayaran)
        $order = Order::create([
            'user_id'      => $request->customer_id,
            'order_date'   => $request->order_date,
            'status'       => 'Menunggu Pembayaran',
            'total_amount' => 0,
        ]);

        $total = 0;

        // 2. Loop setiap produk
        foreach ($request->products as $idx => $productId) {
            $product = Product::findOrFail($productId);
            $qty     = $request->quantities[$idx];

            if ($product->stock < $qty) {
                return back()->withErrors("Stok {$product->name} tinggal {$product->stock}");
            }

            $subtotal = $product->price * $qty;

            $order->items()->create([
                'product_id' => $productId,
                'quantity'   => $qty,
                'price'      => $product->price,
                'subtotal'   => $subtotal,
            ]);

            $product->decrement('stock', $qty);

            StockMovement::create([
                'product_id' => $productId,
                'type'       => 'OUT',
                'quantity'   => $qty,
            ]);

            $total += $subtotal;
        }

        $order->update(['total_amount' => $total]);

        return redirect()->route('orders.index')
                         ->with('success', 'Order berhasil dibuat.');
    }

    /* ----------  4. SHOW ---------- */
    public function show(Order $order)
    {
        $order->load('items.product', 'customer');
        return view('orders.show', compact('order'));
    }

    /* ----------  5. UPDATE STATUS ---------- */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:Menunggu Pembayaran,Sudah Dibayar,Dibatalkan',
        ]);

        $order->update([
            'status' => $request->status,
        ]);

        return redirect()->route('orders.index')->with('success', 'Status order berhasil diperbarui.');
    }
}
