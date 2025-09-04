@extends('layouts.app')
@section('content')
<h3>Detalle Invitado</h3>
<ul class="list-group">
  <li class="list-group-item"><b>ID:</b> {{ $invitado->invitado_id }}</li>
  <li class="list-group-item"><b>Evento:</b>
    @if($invitado->evento)
      <a href="{{ route('eventos.show',$invitado->evento) }}">{{ $invitado->evento->titulo }}</a>
    @else
      —
    @endif
  </li>
  <li class="list-group-item"><b>Nombre:</b> {{ $invitado->nombre }}</li>
  <li class="list-group-item"><b>Email:</b> {{ $invitado->email }}</li>
  <li class="list-group-item"><b>Número:</b> {{ $invitado->numero }}</li>
  <li class="list-group-item"><b>Tipo:</b> {{ $invitado->tipo_invitado }}</li>
  <li class="list-group-item"><b>Asistencia:</b> {{ $invitado->asistencia ? 'Sí' : 'No' }}</li>
  <li class="list-group-item"><b>Activo:</b> {{ $invitado->activo ? 'Sí' : 'No' }}</li>
</ul>
<a href="{{ route('invitados.index') }}" class="btn btn-secondary mt-3">Volver</a>
@endsection
