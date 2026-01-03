@extends('user.layout')

@section('content')
    <h4>Pesanan Saya</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>Rp {{ number_format($order->total_harga) }}</td>
                    <td>
                        <span class="badge bg-info">
                            {{ $order->status }}
                        </span>
                    </td>
                    <td>{{ $order->created_at->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        Belum ada pesanan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection