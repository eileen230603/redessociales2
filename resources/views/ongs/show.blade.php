@extends('layouts.app')
@section('content')
<h3>Detalle ONG</h3>
<ul class="list-group">
  <li class="list-group-item"><b>ID Usuario:</b> {{ $ong->id_usuario }}</li>
  <li class="list-group-item"><b>Nombre:</b> {{ $ong->nombre_ong }}</li>
  <li class="list-group-item"><b>NIT:</b> {{ $ong->NIT }}</li>
  <li class="list-group-item"><b>Teléfono:</b> {{ $ong->telefono }}</li>
  <li class="list-group-item"><b>Sitio web:</b> <a href="{{ $ong->sitio_web }}" target="_blank">{{ $ong->sitio_web }}</a></li>
  <li class="list-group-item"><b>Dirección:</b> {{ $ong->direccion }}</li>
  <li class="list-group-item"><b>Activo:</b> {{ $ong->activo ? 'Sí' : 'No' }}</li>
  <li class="list-group-item"><b>Descripción:</b><br>{{ $ong->descripcion }}</li>
</ul>

<h5 class="mt-4">Eventos</h5>
@if($ong->eventos->isEmpty())
  <div class="alert alert-secondary">Sin eventos.</div>
@else
  <ul class="list-group">
    @foreach($ong->eventos as $e)
      <li class="list-group-item">
        <a href="{{ route('eventos.show', $e) }}">{{ $e->titulo }}</a>
        <span class="text-muted">— {{ $e->f_inicio }}</span>
      </li>
    @endforeach
  </ul>
@endif

<a href="{{ route('ongs.index') }}" class="btn btn-secondary mt-3">Volver</a>
@endsection
