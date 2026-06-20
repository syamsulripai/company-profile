@extends('layouts.public')

@section('content')

<div class="card mb-4">

    <div class="card-body">

        <h2>Selamat Datang di Kuliner Nusantara</h2>

        <p>
            Kuliner Nusantara adalah platform yang memperkenalkan
            berbagai makanan khas Indonesia dari Sabang sampai Merauke.
            Kami menyediakan informasi kuliner, rekomendasi makanan,
            dan produk khas daerah yang dapat dinikmati oleh semua kalangan.
        </p>

    </div>

</div>

<h3>Artikel Terbaru</h3>

<div class="row">

@foreach($article as $a)

<div class="col-md-4 mb-3">

<div class="card">

<div class="card-body">

<h5>{{ $a->judul }}</h5>

<p>{{ Str::limit($a->isi,80) }}</p>

<a href="/artikel/{{ $a->id }}"
class="btn btn-primary">

Baca

</a>

</div>

</div>

</div>

@endforeach

</div>


<h3 class="mt-4">Produk Terbaru</h3>

<div class="row">

@foreach($product as $p)

<div class="col-md-4 mb-3">

<div class="card">

<div class="card-body">

<h5>{{ $p->nama }}</h5>

<p>{{ Str::limit($p->deskripsi,80) }}</p>

<a href="/produk/{{ $p->id }}"
class="btn btn-success">

Lihat

</a>

</div>

</div>

</div>

@endforeach

</div>

@endsection