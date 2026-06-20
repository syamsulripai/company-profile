@extends('layouts.app')


@section('content')


<div class="card">

<div class="card-body">


<h3 class="mb-3">
Tambah Artikel
</h3>


<form action="/articles" method="POST" enctype="multipart/form-data">


@csrf


<div class="mb-3">

<label class="form-label">
Judul Artikel
</label>

<input type="text"
name="judul"
class="form-control">

</div>



<div class="mb-3">

<label class="form-label">
Isi Artikel
</label>


<textarea 
name="isi"
class="form-control"
rows="5"></textarea>


</div>



<div class="mb-3">

<label class="form-label">
Gambar
</label>


<input type="file"
name="gambar"
class="form-control">


</div>



<button class="btn btn-success">
Simpan
</button>


<a href="/articles" 
class="btn btn-secondary">

Kembali

</a>


</form>


</div>

</div>


@endsection