<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index()
    {
        //
         $products = Product::orderBy('name', 'asc')->get();
         return view('products.index', compact('products'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        //
        return view('products.create');
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'code'      => 'required|string|max:50|unique:products,code',
            'name'      => 'required|string|max:255',
            'price'     => 'required|numeric|min:0',
            'stock'     => 'required|integer|min:0',
            'unit'      => 'required|string|max:20',
            'is_active' => 'nullable|boolean',
        ]);
        
        // 2. Simpan ke database
        Product::create([
            'code'      => $validated['code'],
            'name'      => $validated['name'],
            'price'     => $validated['price'],
            'stock'     => $validated['stock'],
            'unit'      => $validated['unit'],
            'is_active' => $request->has('is_active'),
        ]);
        
        // 3. Redirect kembali ke index
        return redirect()
        ->route('products.index')
        ->with('success', 'Produk berhasil ditambahkan');
    }

    // Menampilkan detail produk (opsional)
    public function show(Product $product)
    {
        //
    }

    // Menampilkan form edit produk
    public function edit(Product $product)
    {
        //
        return view('products.edit', compact('product'));
    }

    // Memperbarui data produk
    public function update(Request $request, Product $product)
    {
        //
        $validated = $request->validate([
            'code'  => 'required|string|max:50|unique:products,code,' . $product->id,
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'unit'  => 'required|string|max:20',
        ]);

        $product->update([
            'code'      => $validated['code'],
            'name'      => $validated['name'],
            'price'     => $validated['price'],
            'stock'     => $validated['stock'],
            'unit'      => $validated['unit'],
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()
        ->route('products.index')
        ->with('success', 'Produk berhasil diperbarui');
    }

    // Menghapus produk
    public function destroy(Product $product)
    {
        //
        $product->delete();

    return redirect()
        ->route('products.index')
        ->with('success', 'Produk berhasil dihapus');
    }
}
