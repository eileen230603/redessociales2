@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h3>Usuarios</h3>
  <a class="btn btn-primary" href="{{ route('usuarios.create') }}">Nuevo</a>
</div>

@if($usuarios->count()===0)
  <div class="alert alert-info">Aún no hay usuarios.</div>
@else
<table class="table table-striped">
  <thead>
    <tr>
      <th>ID</th><th>Usuario</th><th>Correo</th><th>Tipo</th><th>Activo</th>
      <th class="text-end">Acciones</th>
    </tr>
  </thead>
  <tbody>
  @foreach($usuarios as $u)
    <tr>
      <td>{{ $u->id_usuario }}</td>
      <td>{{ $u->nombre_usuario }}</td>
      <td>{{ $u->correo_electronico }}</td>
      <td>{{ $u->tipo_usuario }}</td>
      <td>{{ $u->activo ? 'Sí' : 'No' }}</td>
      <td class="text-end">
        <a class="btn btn-sm btn-info" href="{{ route('usuarios.show',$u) }}">Ver</a>
        <a class="btn btn-sm btn-warning" href="{{ route('usuarios.edit',$u) }}">Editar</a>
        <form action="{{ route('usuarios.destroy',$u) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar?')">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Borrar</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>

<div class="mt-2">{{ $usuarios->links() }}</div>
@endif
@endsection
