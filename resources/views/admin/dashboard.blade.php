@extends('admin.layout')

@section('content')
    <h4>Dashboard</h4>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6>Total Produk</h6>
                    <h3>{{ $totalProduk }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h6>Pending</h6>
                    <h3>{{ $totalPending }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6>Diproses</h6>
                    <h3>{{ $totalDiproses }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <h6>Dikirim</h6>
                    <h3>{{ $totalDikirim }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6>Pesanan Selesai</h6>
                    <h3>{{ $totalSelesai }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- GANTI GRAFIK -->
    <div class="card">
        <div class="card-body text-center">
            <h5 class="fw-bold">Website ini kelola produk</h5>
            <p class="text-muted">
                Sistem admin Frozen Food untuk mengelola produk, pesanan, dan status pengiriman.
            </p>
        </div>
    </div>
@endsection