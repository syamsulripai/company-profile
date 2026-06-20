<!DOCTYPE html>
<html>

<head>

<title>Company Profile</title>

<link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">

</head>

<body class="d-flex flex-column min-vh-100">


<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="/">
Company Profile
</a>

<div>

<a href="/" class="btn btn-outline-light me-2">
Home
</a>

<a href="/artikel" class="btn btn-outline-light me-2">
Artikel
</a>

<a href="/produk" class="btn btn-outline-light me-2">
Produk
</a>

<a href="/login" class="btn btn-warning">
Login
</a>

</div>

</div>

</nav>



<div class="container mt-4 flex-grow-1">

@yield('content')

</div>

<footer class="bg-dark text-white text-center p-4">

    <h5>Kuliner Nusantara</h5>

    <p class="mb-1">
        Jl. Raya Kuliner No. 123, Jakarta, Indonesia
    </p>

    <p class="mb-1">
        Email: info@kulinernusantara.com
    </p>

    <p class="mb-1">
        Telepon: (021) 1234-5678
    </p>

    <p class="mb-2">
        Instagram: @kulinernusantara |
        Facebook: Kuliner Nusantara |
        TikTok: @kulinernusantara
    </p>

    <p class="mb-0">
        © {{ date('Y') }} Kuliner Nusantara
    </p>

</footer>

<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>

</body>

</html>