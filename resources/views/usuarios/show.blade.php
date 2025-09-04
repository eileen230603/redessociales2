@extends('layouts.app')
@section('content')
<h3>Detalle de usuario</h3>
<ul class="list-group">
  <li class="list-group-item"><b>ID:</b> {{ $usuario->id_usuario }}</li>
  <li class="list-group-item"><b>Usuario:</b> {{ $usuario->nombre_usuario }}</li>
  <li class="list-group-item"><b>Correo:</b> {{ $usuario->correo_electronico }}</li>
  <li class="list-group-item"><b>Tipo:</b> {{ $usuario->tipo_usuario }}</li>
  <li class="list-group-item"><b>Activo:</b> {{ $usuario->activo ? 'Sí' : 'No' }}</li>
</ul>
<a href="{{ route('usuarios.index') }}" class="btn btn-secondary mt-3">Volver</a>
@endsection
