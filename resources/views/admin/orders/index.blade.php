@extends('admin.layout')

@section('content')
    <h4>Data Pesanan</h4>

    <table class="table table-bordered">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama User</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Ubah Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $order->user->name ?? '-' }}</td>
                    <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>

                    {{-- STATUS BADGE --}}
                    <td>
                        @php
                            $statusClass = match ($order->status) {
                                'pending' => 'bg-secondary',
                                'diproses' => 'bg-primary',
                                'dikirim' => 'bg-info',
                                'selesai' => 'bg-success',
                                default => 'bg-dark',
                            };
                        @endphp

                        <span class="badge {{ $statusClass }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>

                    {{-- UBAH STATUS --}}
                    <td>
                        <form method="POST" action="{{ url('/admin/orders/update-status/' . $order->id) }}">
                            @csrf
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>
                                    pending
                                </option>
                                <option value="diproses" {{ $order->status === 'diproses' ? 'selected' : '' }}>
                                    diproses
                                </option>
                                <option value="dikirim" {{ $order->status === 'dikirim' ? 'selected' : '' }}>
                                    dikirim
                                </option>
                                <option value="selesai" {{ $order->status === 'selesai' ? 'selected' : '' }}>
                                    selesai
                                </option>
                            </select>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        Belum ada pesanan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection