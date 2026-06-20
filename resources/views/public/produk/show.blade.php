@extends('layouts.public')

@section('content')

<h2>

{{ $product->nama }}

</h2>

@if($product->gambar)

<img src="{{ asset('storage/'.$product->gambar) }}"
width="400"
class="mb-3">

@endif

<p>

{{ $product->deskripsi }}

</p>

<a href="/produk"
class="btn btn-secondary">

Kembali

</a>

@endsection