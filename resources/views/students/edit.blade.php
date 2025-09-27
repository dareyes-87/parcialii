@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">Editar solicitud</h1>
@if ($errors->any())
<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<form method="POST" action="{{ route('students.update',$student) }}" enctype="multipart/form-data" class="row g-3">
@csrf @method('PUT')
@include('students.partials.form')
<div class="col-12 d-flex gap-2">
<button class="btn btn-primary">Actualizar</button>
<a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
</form>
@endsection