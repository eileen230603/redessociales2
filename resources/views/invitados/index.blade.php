@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Invitados</h3>
  <a href="{{ route('invitados.create') }}" class="btn btn-primary">Nuevo Invitado</a>
</div>

@if($invitados->isEmpty())
  <div class="alert alert-info">No hay invitados.</div>
@else
<table class="table table-striped">
  <thead>
    <tr>
      <th>ID</th>
      <th>Evento</th>
      <th>Nombre</th>
      <th>Email</th>
      <th>Tipo</th>
      <th>Asistencia</th>
      <th class="text-end">Acciones</th>
    </tr>
  </thead>
  <tbody>
    @foreach($invitados as $inv)
    <tr>
      <td>{{ $inv->invitado_id }}</td>
      <td>
        @if($inv->evento)
          <a href="{{ route('eventos.show',$inv->evento) }}">{{ $inv->evento->titulo }}</a>
        @else
          —
        @endif
      </td>
      <td>{{ $inv->nombre }}</td>
      <td>{{ $inv->email }}</td>
      <td>{{ $inv->tipo_invitado }}</td>
      <td>{{ $inv->asistencia ? 'Sí' : 'No' }}</td>
      <td class="text-end">
        <a class="btn btn-sm btn-info" href="{{ route('invitados.show',$inv) }}">Ver</a>
        <a class="btn btn-sm btn-warning" href="{{ route('invitados.edit',$inv) }}">Editar</a>
        <form action="{{ route('invitados.destroy',$inv) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar invitado?')">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Borrar</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
{{ $invitados->links() }}
@endif
@endsection
