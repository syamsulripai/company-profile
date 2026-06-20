@extends('layouts.public')

@section('content')

<h2>Artikel</h2>

<div class="row">

@if($articles->count() == 0)

<div class="col-12">

<div class="alert alert-info">

Belum ada artikel

</div>

</div>

@else

@foreach($articles as $a)

<div class="col-md-4 mb-3">

<div class="card h-100">

@if($a->gambar)

<img src="{{ asset('storage/'.$a->gambar) }}"
class="card-img-top">

@endif

<div class="card-body">

<h5>

{{ $a->judul }}

</h5>

<p>

{{ Str::limit($a->isi,100) }}

</p>

<a href="/artikel/{{ $a->id }}"
class="btn btn-primary">

Baca Selengkapnya

</a>

</div>

</div>

</div>

@endforeach

@endif

</div>

@endsection