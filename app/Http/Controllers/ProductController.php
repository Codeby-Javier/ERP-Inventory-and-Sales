<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /* ---------- index ---------- */
    public function index()
    {
        $products = Product::with('category')->get();
        return view('products.index', compact('products'));
    }

    /* ---------- create ---------- */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /* ---------- store ---------- */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product = Product::create($request->only('name', 'price', 'stock', 'category_id'));

        StockMovement::create([
            'product_id' => $product->id,
            'type'       => 'in',
            'quantity'   => $request->stock,
        ]);

        return redirect()->route('products.index')
                         ->with('success', 'Product created!');
    }

    /* ---------- show ---------- */
    public function show(Product $product)
    {
        //
    }

    /* ---------- edit ---------- */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /* ---------- update (yang disesuaikan) ---------- */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id', // tetap ada
        ]);

        // Hitung selisih stok untuk catat gerakan
        $oldStock = $product->stock;
        $newStock = $request->stock;
        $diff     = $newStock - $oldStock;

        $product->update([
            'name'  => $request->name,
            'price' => $request->price,
            'stock' => $newStock,
            'category_id' => $request->category_id,
        ]);

        // Catat pergerakan stok (IN/OUT)
        if ($diff !== 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'type'       => $diff > 0 ? 'IN' : 'OUT',
                'quantity'   => abs($diff),
            ]);
        }

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diupdate!');
    }

    /* ---------- destroy ---------- */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
                         ->with('success', 'Product deleted!');
    }
}