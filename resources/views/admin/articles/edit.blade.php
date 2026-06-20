@extends('layouts.app')


@section('content')


<div class="card">

<div class="card-body">


<h3>
Edit Artikel
</h3>



<form action="/articles/{{ $article->id }}"
method="POST"
enctype="multipart/form-data">


@csrf

@method('PUT')



<div class="mb-3">

<label>
Judul
</label>


<input type="text"
name="judul"
class="form-control"
value="{{ $article->judul }}">


</div>




<div class="mb-3">

<label>
Isi
</label>


<textarea 
name="isi"
class="form-control"
rows="5">{{ $article->isi }}</textarea>


</div>




<div class="mb-3">

<label>
Gambar Baru
</label>


<input type="file"
name="gambar"
class="form-control">


</div>



<button class="btn btn-success">

Update

</button>



<a href="/articles"
class="btn btn-secondary">

Kembali

</a>



</form>


</div>

</div>


@endsection