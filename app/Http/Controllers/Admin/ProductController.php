<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(Request $request)
    {
        // Validasi sesuai FORM
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'stok' => 'required|numeric',
            'image' => 'nullable|image'
        ]);

        // Upload gambar
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
        } else {
            $filename = 'default.jpg';
        }

        // SIMPAN KE DB (mapping FIELD)
        Product::create([
            'nama_produk' => $request->name,   // 🔥 INI FIX ERROR
            'harga' => $request->price,  // 🔥
            'stok' => $request->stok,
            'gambar_produk' => $filename,
        ]);

        return redirect('/admin/products')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        // Validasi
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'stok' => 'required|numeric',
            'image' => 'nullable|image'
        ]);

        $product = Product::findOrFail($id);

        // Upload gambar (jika ada)
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $filename);
        } else {
            $filename = $product->gambar_produk; // 🔥 JANGAN default lagi
        }

        // Update data
        $product->update([
            'nama_produk' => $request->name,   // 🔥 FIX NULL
            'harga' => $request->price,
            'stok' => $request->stok,
            'gambar_produk' => $filename,
        ]);

        return redirect('/admin/products')
            ->with('success', 'Produk berhasil diupdate');
    }


    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return back();
    }
}
