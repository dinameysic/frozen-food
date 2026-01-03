<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">

                <div class="card">
                    <div class="card-body">
                        <h4 class="text-center mb-3">Register</h4>

                        <form method="POST" action="/register">
                            @csrf

                            <div class="mb-3">
                                <label>Nama</label>
                                <input type="text" name="name" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control">
                            </div>

                            <button class="btn btn-success w-100">Daftar</button>
                        </form>

                        <div class="text-center mt-3">
                            <a href="/login">Login</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>