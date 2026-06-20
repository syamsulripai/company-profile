@extends('layouts.public')


@section('content')

<h2>

{{ $article->judul }}

</h2>


@if($article->gambar)

<img src="{{ asset('storage/'.$article->gambar) }}"
width="400"
class="mb-3">

@endif


<p>

{{ $article->isi }}

</p>

<a href="/artikel"
class="btn btn-secondary mb-5">

Kembali

</a>

@endsection