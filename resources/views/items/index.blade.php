@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
<h1 class="h3 mb-0">Items</h1>
<a href="{{ route('items.create') }}" class="btn btn-primary">Nuevo</a>
</div>


@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif


<form class="row g-2 mb-3">
<div class="col-md-6">
<input name="q" value="{{ $q }}" class="form-control" placeholder="Buscar por nombre, código o categoría">
</div>
<div class="col-auto"><button class="btn btn-outline-light">Buscar</button></div>
<div class="col-auto"><a class="btn btn-outline-secondary" href="{{ route('items.index') }}">Limpiar</a></div>
</form>


<table class="table table-dark table-striped align-middle">
<thead>
<tr>
<th>Nombre</th>
<th>Código</th>
<th>Categoría</th>
<th class="text-end">Acciones</th>
</tr>
</thead>
<tbody>
@forelse($items as $it)
<tr>
<td>{{ $it->nombre }}</td>
<td>{{ $it->codigo }}</td>
<td>{{ $it->categoria }}</td>
<td class="text-end d-flex gap-2 justify-content-end">
<a class="btn btn-sm btn-outline-secondary" href="{{ route('items.show', $it) }}">Ver</a>
<a class="btn btn-sm btn-outline-primary" href="{{ route('items.edit', $it) }}">Editar</a>
<form method="POST" action="{{ route('items.destroy', $it) }}" onsubmit="return confirm('¿Eliminar registro?')">
@csrf @method('DELETE')
<button class="btn btn-sm btn-outline-danger">Eliminar</button>
</form>
</td>
</tr>
@empty
<tr><td colspan="4">No hay registros.</td></tr>
@endforelse
</tbody>
</table>


{{ $items->links() }}
@endsection