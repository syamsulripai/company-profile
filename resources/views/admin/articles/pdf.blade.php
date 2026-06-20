<!DOCTYPE html>
<html>

<head>

<title>Laporan Artikel</title>

<style>

table{

width:100%;
border-collapse:collapse;

}

table,th,td{

border:1px solid black;
padding:8px;

}

h2{

text-align:center;

}

</style>

</head>

<body>

<h2>
Laporan Data Artikel
</h2>

<table>

<tr>

<th>No</th>
<th>Judul</th>
<th>Isi</th>

</tr>

@foreach($articles as $a)

<tr>

<td>
{{ $loop->iteration }}
</td>

<td>
{{ $a->judul }}
</td>

<td>
{{ $a->isi }}
</td>

</tr>

@endforeach

</table>

</body>

</html>