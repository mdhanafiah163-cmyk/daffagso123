<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'      => ['required', 'string', 'max:255'],
            'sku'       => ['required', 'string', 'max:255', 'unique:products,sku'],
            'deskripsi' => ['nullable', 'string'],
            'harga'     => ['required', 'numeric', 'min:0', 'max:1000000000'],
            'stok'      => ['required', 'integer', 'min:0'],
            'berat'     => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        Product::create([
            'nama'      => $data['nama'],
            'sku'       => $data['sku'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'harga'     => (int) $data['harga'],
            'stok'      => (int) $data['stok'],
            'berat'     => (int) $data['berat'],
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }
}