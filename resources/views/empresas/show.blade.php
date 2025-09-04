@extends('layouts.app')
@section('content')
<h3>Detalle Empresa</h3>
<ul class="list-group">
  <li class="list-group-item"><b>ID Usuario:</b> {{ $empresa->id_usuario }}</li>
  <li class="list-group-item"><b>Nombre:</b> {{ $empresa->nombre_empresa }}</li>
  <li class="list-group-item"><b>NIT:</b> {{ $empresa->NIT }}</li>
  <li class="list-group-item"><b>Teléfono:</b> {{ $empresa->telefono }}</li>
  <li class="list-group-item"><b>Sitio web:</b> <a href="{{ $empresa->sitio_web }}" target="_blank">{{ $empresa->sitio_web }}</a></li>
  <li class="list-group-item"><b>Dirección:</b> {{ $empresa->direccion }}</li>
  <li class="list-group-item"><b>Activo:</b> {{ $empresa->activo ? 'Sí' : 'No' }}</li>
  <li class="list-group-item"><b>Descripción:</b><br>{{ $empresa->descripcion }}</li>
</ul>
<a href="{{ route('empresas.index') }}" class="btn btn-secondary mt-3">Volver</a>
@endsection
