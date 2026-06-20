@extends('layouts.public')

@section('content')

<h2>Produk</h2>

<div class="row">

@if($products->count() == 0)

<div class="col-12">

<div class="alert alert-info">

Belum ada produk

</div>

</div>

@else

@foreach($products as $p)

<div class="col-md-4 mb-3">

<div class="card h-100">

@if($p->gambar)

<img src="{{ asset('storage/'.$p->gambar) }}"
class="card-img-top">

@endif

<div class="card-body">

<h5>

{{ $p->nama }}

</h5>

<p>

{{ Str::limit($p->deskripsi,100) }}

</p>

<a href="/produk/{{ $p->id }}"
class="btn btn-primary">

Lihat Detail

</a>

</div>

</div>

</div>

@endforeach

@endif

</div>

@endsection