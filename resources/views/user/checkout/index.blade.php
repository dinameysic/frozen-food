@extends('user.layout')

@section('content')
    <h4>Checkout</h4>

    <form method="POST" action="{{ url('/checkout/process') }}">
        @csrf

        <div class="mb-3">
            <label>Alamat Pengiriman</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>

        <p>Total Bayar:
            <strong>Rp {{ number_format($total) }}</strong>
        </p>

        <button class="btn btn-primary">Proses Pesanan</button>
    </form>
@endsection