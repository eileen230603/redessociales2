@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Eventos</h3>
  <a href="{{ route('eventos.create') }}" class="btn btn-primary">Nuevo Evento</a>
</div>

@if($eventos->isEmpty())
  <div class="alert alert-info">No hay eventos.</div>
@else
<table class="table table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Título</th>
      <th>Inicio</th>
      <th>ONG</th>
      <th>Tipo</th>
      <th class="text-end">Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach($eventos as $e)
    <tr>
      <td>{{ $e->evento_id }}</td>
      <td>{{ $e->titulo }}</td>
      <td>{{ $e->f_inicio }}</td>
      <td>{{ optional($e->ong)->nombre_ong }}</td>
      <td>{{ $e->tipo_evento }}</td>
      <td class="text-end">
        <a class="btn btn-sm btn-info" href="{{ route('eventos.show',$e) }}">Ver</a>
        <a class="btn btn-sm btn-warning" href="{{ route('eventos.edit',$e) }}">Editar</a>
        <form action="{{ route('eventos.destroy',$e) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar evento?')">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Borrar</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
{{ $eventos->links() }}
@endif
@endsection
