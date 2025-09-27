<!doctype html>
<html lang="es"><head>
<meta charset="utf-8"><style>
body{font-family: DejaVu Sans, sans-serif; font-size:12px}
.table{width:100%; border-collapse:collapse}
.table th,.table td{border:1px solid #777; padding:4px}
.table th{background:#efefef}
</style></head><body>
<h3>Reporte de Estudiantes — {{ $generated_at }}</h3>
<table class="table">
<thead><tr>
<th>#</th><th>Tipo</th><th>Carné</th><th>Nombre</th><th>DPI</th><th>Facultad</th><th>Estado</th>
</tr></thead>
<tbody>
@foreach($students as $i=>$s)
<tr>
<td>{{ $i+1 }}</td>
<td>{{ ucfirst($s->tipo) }}</td>
<td>{{ $s->carne }}</td>
<td>{{ $s->nombres }} {{ $s->apellidos }}</td>
<td>{{ $s->dpi }}</td>
<td>{{ optional($s->faculty)->nombre }}</td>
<td>{{ ucfirst($s->estado) }}</td>
</tr>
@endforeach
</tbody>
</table>
</body></html>