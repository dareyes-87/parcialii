@extends('layouts.app')
@section('content')
<a class="btn btn-primary" href="{{ route('students.create') }}">Nueva solicitud</a>
</div>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif


<form class="row gy-2 gx-2 mb-3">
<div class="col-md-3">
<input name="q" value="{{ $q }}" class="form-control" placeholder="Buscar: nombre, carné, DPI">
</div>
<div class="col-md-2">
<select name="tipo" class="form-select">
<option value="">Tipo (todos)</option>
@foreach(['estudiante','docente','egresado','administrativo'] as $t)
<option value="{{ $t }}" @selected($tipo===$t)>{{ ucfirst($t) }}</option>
@endforeach
</select>
</div>
<div class="col-md-3">
<select name="fac" class="form-select">
<option value="">Facultad (todas)</option>
@foreach($faculties as $f)
<option value="{{ $f->id }}" @selected($fac==$f->id)>{{ $f->nombre }}</option>
@endforeach
</select>
</div>
<div class="col-md-2">
<select name="estado" class="form-select">
<option value="">Estado (todos)</option>
@foreach(['pendiente','atendido'] as $e)
<option value="{{ $e }}" @selected($estado===$e)>{{ ucfirst($e) }}</option>
@endforeach
</select>
</div>
<div class="col-md-2 d-flex gap-2">
<button class="btn btn-outline-light w-100">Filtrar</button>
<a class="btn btn-outline-secondary w-100" href="{{ route('students.index') }}">Limpiar</a>
</div>
</form>


<table class="table table-dark table-striped align-middle">
<thead><tr>
<th>Tipo</th>
<th>Carné</th>
<th>Nombre</th>
<th>DPI</th>
<th>Facultad</th>
<th>Estado</th>
<th class="text-end">Acciones</th>
</tr></thead>
<tbody>
@forelse($students as $s)
<tr>
<td>{{ ucfirst($s->tipo) }}</td>
<td>{{ $s->carne }}</td>
<td>{{ $s->nombres }} {{ $s->apellidos }}</td>
<td>{{ $s->dpi }}</td>
<td>{{ $s->faculty->nombre }}</td>
<td>
<span class="badge bg-{{ $s->estado==='pendiente'?'warning':'success' }}">{{ ucfirst($s->estado) }}</span>
</td>
<td class="text-end d-flex gap-2 justify-content-end">
<a class="btn btn-sm btn-outline-secondary" href="{{ route('students.show',$s) }}">Ver</a>
<a class="btn btn-sm btn-outline-primary" href="{{ route('students.edit',$s) }}">Editar</a>
<form method="POST" action="{{ route('students.destroy',$s) }}" onsubmit="return confirm('¿Eliminar?')">
@csrf @method('DELETE')
<button class="btn btn-sm btn-outline-danger">Eliminar</button>
</form>
</td>
</tr>
@empty
<tr><td colspan="7">Sin resultados.</td></tr>
@endforelse
</tbody>
</table>


{{ $students->links() }}
@endsection