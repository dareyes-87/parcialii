@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">Nuevo Item</h1>
@if ($errors->any())
<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
<form method="POST" action="{{ route('items.store') }}" class="row g-3">
@csrf
<div class="col-md-6"><label class="form-label">Nombre *</label>
<input name="nombre" class="form-control" value="{{ old('nombre') }}" required></div>
<div class="col-md-3"><label class="form-label">Código</label>
<input name="codigo" class="form-control" value="{{ old('codigo') }}"></div>
<div class="col-md-3"><label class="form-label">Categoría</label>
<input name="categoria" class="form-control" value="{{ old('categoria') }}"></div>
<div class="col-md-3"><label class="form-label">Precio/Salario</label>
<input type="number" step="0.01" name="precio" class="form-control" value="{{ old('precio') }}"></div>
<div class="col-md-3"><label class="form-label">Cantidad/Stock</label>
<input type="number" name="cantidad" class="form-control" value="{{ old('cantidad') }}"></div>
<div class="col-md-3"><label class="form-label">Teléfono</label>
<input name="telefono" class="form-control" value="{{ old('telefono') }}"></div>
<div class="col-md-3"><label class="form-label">Email</label>
<input type="email" name="email" class="form-control" value="{{ old('email') }}"></div>
<div class="col-md-3"><label class="form-label">Fecha</label>
<input type="date" name="fecha" class="form-control" value="{{ old('fecha') }}"></div>
<div class="col-md-3"><label class="form-label">Estado *</label>
<select name="estado" class="form-select" required>
<option value="activo" @selected(old('estado')==='activo')>Activo</option>
<option value="inactivo" @selected(old('estado')==='inactivo')>Inactivo</option>
</select>
</div>
<div class="col-12"><label class="form-label">Notas</label>
<textarea name="notas" rows="3" class="form-control">{{ old('notas') }}</textarea></div>
<div class="col-12 d-flex gap-2">
<button class="btn btn-primary">Guardar</button>
<a href="{{ route('items.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</div>
</form>
@endsection