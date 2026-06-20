<!DOCTYPE html>
<html>

<head>

<title>Laporan Produk</title>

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
Laporan Data Produk
</h2>

<table>

<tr>

<th>No</th>
<th>Nama Produk</th>
<th>Deskripsi</th>

</tr>

@foreach($products as $p)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $p->nama }}</td>

<td>{{ $p->deskripsi }}</td>

</tr>

@endforeach

</table>

</body>

</html>