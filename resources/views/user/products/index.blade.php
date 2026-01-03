@extends('user.layout')

@section('content')
    <h4>Daftar Frozen Food</h4>

    <div class="row">
        @foreach($products as $product)
            <div class="col-md-3">
                <div class="card mb-3">
                    <img src="{{ asset('uploads/products/' . $product->gambar_produk) }}" class="card-img-top">

                    <div class="card-body">
                        <h6>{{ $product->nama_produk }}</h6>
                        <p>Rp {{ number_format($product->harga) }}</p>

                        <form method="POST" action="{{ url('/cart/add') }}">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button class="btn btn-sm btn-success">Tambah ke Keranjang</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection