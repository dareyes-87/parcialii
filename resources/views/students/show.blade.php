@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">Detalle</h1>
<div class="card bg-secondary-subtle text-dark"><div class="card-body">
<dl class="row mb-0">
<dt class="col-sm-3">Tipo</dt><dd class="col-sm-9">{{ ucfirst($student->tipo) }}</dd>
<dt class="col-sm-3">Carné</dt><dd class="col-sm-9">{{ $student->carne ?: '—' }}</dd>
<dt class="col-sm-3">Nombre</dt><dd class="col-sm-9">{{ $student->nombres }} {{ $student->apellidos }}</dd>
<dt class="col-sm-3">DPI</dt><dd class="col-sm-9">{{ $student->dpi }}</dd>
<dt class="col-sm-3">Email</dt><dd class="col-sm-9">{{ $student->email1 }}</dd>
<dt class="col-sm-3">Teléfono</dt><dd class="col-sm-9">{{ $student->telefono1 }}</dd>
<dt class="col-sm-3">Facultad</dt><dd class="col-sm-9">{{ $student->faculty->nombre }}</dd>
<dt class="col-sm-3">Estado</dt><dd class="col-sm-9">{{ ucfirst($student->estado) }}</dd>
<dt class="col-sm-3">DPI adjunto</dt>
<dd class="col-sm-9">
@if($student->dpi_file_path)
<a class="btn btn-sm btn-outline-dark" target="_blank" href="{{ asset('storage/'.$student->dpi_file_path) }}">Ver archivo</a>
@else — @endif
</dd>
</dl>
</div></div>
<div class="mt-3 d-flex gap-2">
<a href="{{ route('students.edit',$student) }}" class="btn btn-primary">Editar</a>
<a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Volver</a>
</div>
@endsection