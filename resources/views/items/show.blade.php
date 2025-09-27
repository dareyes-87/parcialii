@extends('layouts.app')
@section('content')
<h1 class="h3 mb-3">Detalle</h1>
<div class="card bg-secondary-subtle text-dark">
<div class="card-body">
<dl class="row mb-0">
<dt class="col-sm-3">Nombre</dt>
<dd class="col-sm-9">{{ $item->nombre }}</dd>
<dt class="col-sm-3">Código</dt>
<dd class="col-sm-9">{{ $item->codigo ?: '—' }}</dd>
<dt class="col-sm-3">Categoría</dt>
<dd class="col-sm-9">{{ $item->categoria ?: '—' }}</dd>
<dt class="col-sm-3">Precio/Salario</dt>
<dd class="col-sm-9">{{ $item->precio !== null ? number_format($item->precio,2) : '—' }}</dd>
<dt class="col-sm-3">Cantidad/Stock</dt>
<dd class="col-sm-9">{{ $item->cantidad ?? '—' }}</dd>
<dt class="col-sm-3">Teléfono</dt>
<dd class="col-sm-9">{{ $item->telefono ?: '—' }}</dd>
<dt class="col-sm-3">Email</dt>
<dd class="col-sm-9">{{ $item->email ?: '—' }}</dd>
<dt class="col-sm-3">Fecha</dt>
<dd class="col-sm-9">{{ $item->fecha ? $item->fecha->format('d/m/Y') : '—' }}</dd>
<dt class="col-sm-3">Estado</dt>
<dd class="col-sm-9">{{ ucfirst($item->estado) }}</dd>
<dt class="col-sm-3">Notas</dt>
<dd class="col-sm-9">{{ $item->notas ?: '—' }}</dd>
</dl>
</div>
</div>
<div class="mt-3 d-flex gap-2">
<a href="{{ route('items.edit', $item) }}" class="btn btn-primary">Editar</a>
<a href="{{ route('items.index') }}" class="btn btn-outline-secondary">Volver</a>
</div>
@endsection