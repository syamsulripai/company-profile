@extends('layouts.app')


@section('content')


<div class="card">

<div class="card-body">


<h3>
Edit Produk
</h3>



<form action="/products/{{ $product->id }}"
method="POST"
enctype="multipart/form-data">


@csrf

@method('PUT')



<div class="mb-3">

<label>
Nama Produk
</label>


<input type="text"
name="nama"
class="form-control"
value="{{ $product->nama }}">


</div>




<div class="mb-3">

<label>
Deskripsi
</label>


<textarea
name="deskripsi"
class="form-control"
rows="5">{{ $product->deskripsi }}</textarea>


</div>




<div class="mb-3">

<label>
Ganti Gambar
</label>


<input type="file"
name="gambar"
class="form-control">


</div>




@if($product->gambar)

<div class="mb-3">


<p>
Gambar Saat Ini:
</p>


<img src="{{ asset('storage/'.$product->gambar) }}"
width="150">


</div>

@endif




<button class="btn btn-success">

Update

</button>



<a href="/products"
class="btn btn-secondary">

Kembali

</a>



</form>


</div>

</div>


@endsection