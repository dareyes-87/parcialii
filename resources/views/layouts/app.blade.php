<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('app.name','Parcial II') }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white">
<nav class="navbar navbar-dark bg-primary mb-4">
<div class="container">
<a class="navbar-brand" href="{{ route('students.index') }}">{{ config('app.name','Parcial II') }}</a>
</div>
</nav>
<main class="container py-3">@yield('content')</main>
</body>
</html>