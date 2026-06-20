@extends('layouts.app')


@section('content')


<div class="card">

<div class="card-body">


<h3>
Detail Produk
</h3>



<h4>
{{ $product->nama }}
</h4>



@if($product->gambar)

<img src="{{ asset('storage/'.$product->gambar) }}"
width="300"
class="mb-3">

@endif



<p>

{{ $product->deskripsi }}

</p>



<a href="/products"
class="btn btn-secondary">

Kembali

</a>



</div>

</div>


@endsection