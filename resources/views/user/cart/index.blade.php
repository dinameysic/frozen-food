@extends('user.layout')

@section('content')
    <h4>Keranjang Belanja</h4>

    <table class="table">
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>

        @foreach($cart as $item)
            <tr>
                <td>{{ $item->product->nama_produk }}</td>
                <td>Rp {{ number_format($item->product->harga) }}</td>
                <td>
                    <form method="POST" action="{{ url('/cart/update/' . $item->id) }}">
                        @csrf
                        <input type="number" name="qty" value="{{ $item->qty }}" min="1">
                        <button class="btn btn-sm btn-warning">Update</button>
                    </form>
                </td>
                <td>Rp {{ number_format($item->qty * $item->product->harga) }}</td>
                <td>
                    <a href="{{ url('/cart/delete/' . $item->id) }}" class="btn btn-sm btn-danger">Hapus</a>
                </td>
            </tr>
        @endforeach
    </table>

    <a href="{{ url('/checkout') }}" class="btn btn-success">Checkout</a>
@endsection