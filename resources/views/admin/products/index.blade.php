@extends('admin.layout')

@section('content')
    <table>
    <div class="d-flex justify-content-between mb-3">
        <h4>Data Produk</h4>
        <a href="{{ url('/admin/products/create') }}" class="btn btn-success">Tambah Produk</a>

    <table class="table table-bordered table-striped">
        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama_produk }}</td>
                    <td>Rp {{ number_format($p->harga) }}</td>
                    <td>{{ $p->stok }}</td>
                    <td>
                        <a href="{{ url('/admin/products/edit/' . $p->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <a href="{{ url('/admin/products/delete/' . $p->id) }}" class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
    </table>
@endsection