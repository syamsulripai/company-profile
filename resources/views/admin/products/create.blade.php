@extends('layouts.app')


@section('content')


<div class="card">

<div class="card-body">


<h3>
Tambah Produk
</h3>



<form action="/products"
method="POST"
enctype="multipart/form-data">


@csrf



<div class="mb-3">

<label>
Nama Produk
</label>

<input type="text"
name="nama"
class="form-control">


</div>




<div class="mb-3">

<label>
Deskripsi
</label>


<textarea name="deskripsi"
class="form-control"
rows="5"></textarea>


</div>




<div class="mb-3">

<label>
Gambar
</label>


<input type="file"
name="gambar"
class="form-control">


</div>




<button class="btn btn-success">

Simpan

</button>



<a href="/products"
class="btn btn-secondary">

Kembali

</a>


</form>


</div>

</div>


@endsection