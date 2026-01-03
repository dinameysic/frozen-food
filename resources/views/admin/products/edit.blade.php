@extends('admin.layout')

@section('content')
    <h4>Edit Produk</h4>

    <form action="{{ url('/admin/products/update/' . $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" class="form-control" name="name" value="{{ $product->nama_produk }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" class="form-control" name="price" value="{{ $product->harga }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" class="form-control" name="stok" value="{{ $product->stok }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Produk</label>
            <input type="file" class="form-control" name="image">
            <small class="text-muted">
                Gambar saat ini:
                <img src="{{ asset('uploads/products/' . $product->gambar_produk) }}" width="80">
            </small>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ url('/admin/products') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection