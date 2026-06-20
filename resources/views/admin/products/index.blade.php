@extends('layouts.app')


@section('content')


<div class="d-flex justify-content-between align-items-center mb-3">


<h2>
Data Produk
</h2>

<div>

<a href="/products/create"
class="btn btn-primary">

+ Tambah Produk

</a>

<a href="/products-pdf"
class="btn btn-success">

Cetak PDF

</a>

</div>
</div>




<div class="card">

<div class="card-body">


<table class="table table-bordered table-striped">


<thead>

<tr>

<th>No</th>
<th>Nama</th>
<th>Gambar</th>
<th>Deskripsi</th>
<th>Aksi</th>

</tr>


</thead>


<tbody>


@if($products->count() == 0)


<tr>

<td colspan="5" class="text-center">

Belum ada data produk

</td>

</tr>


@else



@foreach($products as $p)


<tr>


<td>
{{ $loop->iteration }}
</td>


<td>
{{ $p->nama }}
</td>



<td>

@if($p->gambar)

<img src="{{ asset('storage/'.$p->gambar) }}"
width="100">

@else

Tidak ada gambar

@endif


</td>



<td>

{{ Str::limit($p->deskripsi,50) }}

</td>



<td>


<a href="/products/{{ $p->id }}/edit"
class="btn btn-warning btn-sm">

Edit

</a>



<a href="/products/{{ $p->id }}"
class="btn btn-info btn-sm">

Lihat

</a>



<form action="/products/{{ $p->id }}"
method="POST"
class="d-inline"
onsubmit="return confirm('Hapus produk ini?')">


@csrf

@method('DELETE')


<button class="btn btn-danger btn-sm">

Hapus

</button>


</form>


</td>


</tr>


@endforeach


@endif


</tbody>

</table>


</div>

</div>


@endsection