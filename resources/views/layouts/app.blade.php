<!DOCTYPE html>
<html>
<head>
<title>
Company Profile
</title>

<link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">

</head>
<body>


<nav class="navbar navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand" href="/admin">
Dashboard
</a>
</div>
</nav>
<div class="container mt-4">
@yield('content')
</div>

<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>

</body>

</html>