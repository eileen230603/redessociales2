@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>ONGs</h3>
  <a href="{{ route('ongs.create') }}" class="btn btn-primary">Nueva ONG</a>
</div>

@if($ongs->isEmpty())
  <div class="alert alert-info">No hay ONGs registradas.</div>
@else
<table class="table table-striped">
  <thead>
    <tr>
      <th>ID Usuario</th>
      <th>Nombre</th>
      <th>Teléfono</th>
      <th>Sitio web</th>
      <th>Activo</th>
      <th class="text-end">Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach($ongs as $o)
    <tr>
      <td>{{ $o->id_usuario }}</td>
      <td>{{ $o->nombre_ong }}</td>
      <td>{{ $o->telefono }}</td>
      <td><a href="{{ $o->sitio_web }}" target="_blank">{{ $o->sitio_web }}</a></td>
      <td>{{ $o->activo ? 'Sí' : 'No' }}</td>
      <td class="text-end">
        <a class="btn btn-sm btn-info" href="{{ route('ongs.show', $o) }}">Ver</a>
        <a class="btn btn-sm btn-warning" href="{{ route('ongs.edit', $o) }}">Editar</a>
        <form action="{{ route('ongs.destroy', $o) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar ONG?')">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Borrar</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
{{ $ongs->links() }}
@endif
@endsection
