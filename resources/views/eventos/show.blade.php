@extends('layouts.app')
@section('content')
<h3>Detalle Evento</h3>
<ul class="list-group">
  <li class="list-group-item"><b>ID:</b> {{ $evento->evento_id }}</li>
  <li class="list-group-item"><b>Título:</b> {{ $evento->titulo }}</li>
  <li class="list-group-item"><b>Inicio:</b> {{ $evento->f_inicio }}</li>
  <li class="list-group-item"><b>Fin:</b> {{ $evento->f_final }}</li>
  <li class="list-group-item"><b>ONG:</b> {{ optional($evento->ong)->nombre_ong }} (ID Usuario: {{ $evento->ong_id }})</li>
  <li class="list-group-item"><b>Tipo:</b> {{ $evento->tipo_evento }}</li>
  <li class="list-group-item"><b>Ubicación:</b> {{ $evento->locacion }}</li>
  <li class="list-group-item"><b>Descripción:</b><br>{{ $evento->descripcion }}</li>
</ul>

<h5 class="mt-4">Invitados</h5>
@if($evento->invitados->isEmpty())
  <div class="alert alert-secondary">Sin invitados aún.</div>
@else
<table class="table table-bordered">
  <thead><tr><th>Nombre</th><th>Email</th><th>Número</th><th>Tipo</th><th>Asistencia</th></tr></thead>
  <tbody>
  @foreach($evento->invitados as $i)
    <tr>
      <td>{{ $i->nombre }}</td>
      <td>{{ $i->email }}</td>
      <td>{{ $i->numero }}</td>
      <td>{{ $i->tipo_invitado }}</td>
      <td>{{ $i->asistencia ? 'Sí' : 'No' }}</td>
    </tr>
  @endforeach
  </tbody>
</table>
@endif

<a href="{{ route('eventos.index') }}" class="btn btn-secondary mt-3">Volver</a>
@endsection
