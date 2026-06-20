@extends('layouts.app')


@section('content')


<div class="card">


<div class="card-body">


<h2>
{{ $article->judul }}
</h2>



@if($article->gambar)

<img src="{{ asset('storage/'.$article->gambar) }}"
class="mb-3"
width="300">

@endif



<p>
{{ $article->isi }}
</p>



<a href="/articles"
class="btn btn-secondary">

Kembali

</a>



</div>


</div>


@endsection