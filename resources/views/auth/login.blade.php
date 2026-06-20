<!DOCTYPE html>
<html>

<head>

    <title>Login Admin</title>

    <link rel="stylesheet"
    href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">

</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header text-center">

                    <h3>Kuliner Nusantara</h3>

<small>Login Admin</small>

                </div>

                <div class="card-body">

                    @if(session('error'))

                    <div class="alert alert-danger">

                        {{ session('error') }}

                    </div>

                    @endif

                    <form action="/login" method="POST">

                        @csrf

                        <div class="mb-3">

                            <label>Email</label>

                            <input type="email"
                            name="email"
                            class="form-control"
                            required>

                        </div>

                        <div class="mb-3">

                            <label>Password</label>

                            <input type="password"
                            name="password"
                            class="form-control"
                            required>

                        </div>

                        <button
                        type="submit"
                        class="btn btn-primary w-100">

                            Login

                        </button>

                    </form>

                    <div class="text-center mt-3">

                        <a href="/">
                            Kembali ke Website
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>

</body>

</html>