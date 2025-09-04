@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Empresas</h3>
  <a href="{{ route('empresas.create') }}" class="btn btn-primary">Nueva Empresa</a>
</div>

@if($empresas->isEmpty())
  <div class="alert alert-info">No hay empresas registradas.</div>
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
    @foreach($empresas as $e)
    <tr>
      <td>{{ $e->id_usuario }}</td>
      <td>{{ $e->nombre_empresa }}</td>
      <td>{{ $e->telefono }}</td>
      <td><a href="{{ $e->sitio_web }}" target="_blank">{{ $e->sitio_web }}</a></td>
      <td>{{ $e->activo ? 'Sí' : 'No' }}</td>
      <td class="text-end">
        <a class="btn btn-sm btn-info" href="{{ route('empresas.show', $e) }}">Ver</a>
        <a class="btn btn-sm btn-warning" href="{{ route('empresas.edit', $e) }}">Editar</a>
        <form action="{{ route('empresas.destroy', $e) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar empresa?')">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Borrar</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
{{ $empresas->links() }}
@endif
@endsection
