@extends('layouts.app')

@section('content')

<div class="mb-4">

    <h2>Admin Kuliner Nusantara</h2>

    <p class="text-muted">
        Selamat datang, {{ session('user')['name'] }}
    </p>

</div>

<div class="row">

    <div class="col-md-6 mb-3">

        <div class="card shadow-sm">

            <div class="card-body text-center">

                <h5>Total Artikel</h5>

                <h1 class="display-4">

                    {{ $jumlahArtikel }}

                </h1>

            </div>

        </div>

    </div>

    <div class="col-md-6 mb-3">

        <div class="card shadow-sm">

            <div class="card-body text-center">

                <h5>Total Produk</h5>

                <h1 class="display-4">

                    {{ $jumlahProduk }}

                </h1>

            </div>

        </div>

    </div>

</div>

<div class="card shadow-sm mt-3">

    <div class="card-body">

        <h4>Menu Cepat</h4>

        <div class="mt-3">

            <a href="/articles" class="btn btn-primary me-2">
                Kelola Artikel
            </a>

            <a href="/products" class="btn btn-success me-2">
                Kelola Produk
            </a>

            <a href="/logout" class="btn btn-danger">
                Logout
            </a>

        </div>

    </div>

</div>

</div>

@endsection