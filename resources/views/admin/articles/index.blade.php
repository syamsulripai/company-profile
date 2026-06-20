@extends('layouts.app')


@section('content')


<div class="d-flex justify-content-between align-items-center mb-3">

<h2>
Data Artikel
</h2>

<div>
<a href="/articles/create" class="btn btn-primary">

+ Tambah Artikel

</a>

<a href="/articles-pdf"
class="btn btn-success">

Cetak PDF

</a>

</div>
</div>




<div class="card">

<div class="card-body">



<table class="table table-striped table-bordered">


<thead>

<tr>

<th>No</th>
<th>Judul</th>
<th>Gambar</th>
<th>Isi</th>
<th>Aksi</th>

</tr>

</thead>



<tbody>



@if($articles->count() == 0)


<tr>

<td colspan="5" class="text-center">

Belum ada data artikel

</td>

</tr>



@else



@foreach($articles as $a)



<tr>


<td>

{{ $loop->iteration }}

</td>



<td>

{{ $a->judul }}

</td>



<td>


@if($a->gambar)


<img src="{{ asset('storage/'.$a->gambar) }}"
width="100">


@else


Tidak ada gambar


@endif


</td>



<td>

{{ Str::limit($a->isi,50) }}

</td>




<td>



<a href="/articles/{{ $a->id }}/edit"

class="btn btn-warning btn-sm">


Edit

</a>




<a href="/articles/{{ $a->id }}"

class="btn btn-info btn-sm">


Lihat

</a>





<form action="/articles/{{ $a->id }}"

method="POST"

class="d-inline"

onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">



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