<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Admin Frozen Food</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background: #212529;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            padding: 12px;
            display: block;
        }

        .sidebar a:hover {
            background: #ffc107;
            color: #000;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">

            <!-- SIDEBAR -->
            <div class="col-md-2 sidebar">
                <h5 class="text-warning text-center py-3">ADMIN</h5>
                <a href="{{ url('/admin/dashboard') }}">Dashboard</a>
                <a href="{{ url('/admin/products') }}">Produk</a>
                <a href="{{ url('/admin/orders') }}">Pesanan</a>
                <a href="{{ url('/logout') }}">Logout</a>
            </div>

            <!-- CONTENT -->
            <div class="col-md-10 p-4">
                @yield('content')
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <footer class="text-center mt-4 py-3 border-top text-muted">
        © {{ date('Y') }} Frozen Food Admin Panel | Kelola Produk & Pesanan
    </footer>

</body>

</html>