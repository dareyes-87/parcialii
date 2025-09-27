@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">Nueva solicitud</h1>
@if ($errors->any())
<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data" class="row g-3">
@csrf
<div class="col-md-3"><label class="form-label">Soy *</label>
<select name="tipo" class="form-select" required>
@foreach(['estudiante','docente','egresado','administrativo'] as $t)
<option value="{{ $t }}" @selected(old('tipo')===$t)>{{ ucfirst($t) }}</option>
@endforeach
</select></div>
<div class="col-md-3"><label class="form-label">Carné</label>
<input name="carne" class="form-control" value="{{ old('carne') }}" placeholder="0000-00-00000"></div>
<div class="col-md-3"><label class="form-label">Nombres *</label>
<input name="nombres" class="form-control" required value="{{ old('nombres') }}"></div>
<div class="col-md-3"><label class="form-label">Apellidos *</label>
<input name="apellidos" class="form-control" required value="{{ old('apellidos') }}"></div>
<div class="col-md-3"><label class="form-label">DPI *</label>
<input name="dpi" class="form-control" required value="{{ old('dpi') }}"></div>
<div class="col-md-3"><label class="form-label">NIT</label>
<input name="nit" class="form-control" value="{{ old('nit') }}"></div>
<div class="col-md-3"><label class="form-label">E-mail *</label>
<input type="email" name="email1" class="form-control" required value="{{ old('email1') }}"></div>
<div class="col-md-3"><label class="form-label">Otro E-mail</label>
<input type="email" name="email2" class="form-control" value="{{ old('email2') }}"></div>
<div class="col-md-3"><label class="form-label">Teléfono *</label>
<input name="telefono1" class="form-control" required value="{{ old('telefono1') }}"></div>
<div class="col-md-3"><label class="form-label">Otro Teléfono</label>
<input name="telefono2" class="form-control" value="{{ old('telefono2') }}"></div>
<div class="col-md-3"><label class="form-label">Facultad *</label>
<select name="faculty_id" class="form-select" required>
@foreach($faculties as $f)
<option value="{{ $f->id }}" @selected(old('faculty_id')==$f->id)>{{ $f->nombre }}</option>
@endforeach
</select></div>
<div class="col-md-3"><label class="form-label">Fecha (opcional)</label>
<input type="date" name="fecha" class="form-control" value="{{ old('fecha') }}"></div>
<div class="col-md-3"><label class="form-label">Estado *</label>
<select name="estado" class="form-select" required>
@foreach(['pendiente','atendido'] as $e)
<option value="{{ $e }}" @selected(old('estado')===$e)>{{ ucfirst($e) }}</option>
@endforeach
</select></div>
<div class="col-md-6"><label class="form-label">Adjuntar DPI (pdf/jpg/png, máx 2MB)</label>
<input type="file" name="dpi_file" class="form-control"></div>
<div class="col-12 d-flex gap-2">
<button class="btn btn-primary">Enviar Solicitud</button>
<a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
</form>
@endsection