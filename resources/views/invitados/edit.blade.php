@extends('layouts.app')
@section('content')
<h3>Editar Invitado #{{ $invitado->invitado_id }}</h3>
<form action="{{ route('invitados.update',$invitado) }}" method="POST" class="row g-3">
  @csrf @method('PUT')

  <div class="col-md-6">
    <label class="form-label">Evento</label>
    <select name="evento_id" class="form-select">
      @foreach($eventos as $e)
        <option value="{{ $e->evento_id }}" @selected(old('evento_id',$invitado->evento_id)==$e->evento_id)>
          [{{ $e->evento_id }}] {{ $e->titulo }} — {{ $e->f_inicio }}
        </option>
      @endforeach
    </select>
    @error('evento_id')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">Nombre</label>
    <input name="nombre" value="{{ old('nombre',$invitado->nombre) }}" class="form-control">
    @error('nombre')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" value="{{ old('email',$invitado->email) }}" class="form-control">
    @error('email')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">Carnet</label>
    <input name="carnet" value="{{ old('carnet',$invitado->carnet) }}" class="form-control">
    @error('carnet')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">Número</label>
    <input name="numero" value="{{ old('numero',$invitado->numero) }}" class="form-control">
    @error('numero')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">Tipo invitado</label>
    <select name="tipo_invitado" class="form-select">
      @foreach(['Ponente','Voluntario','Asistente','Prensa'] as $t)
        <option value="{{ $t }}" @selected(old('tipo_invitado',$invitado->tipo_invitado)==$t)>{{ $t }}</option>
      @endforeach
    </select>
    @error('tipo_invitado')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-3 form-check mt-4">
    <input type="checkbox" class="form-check-input" id="asistencia" name="asistencia" value="1" @checked(old('asistencia',$invitado->asistencia))>
    <label class="form-check-label" for="asistencia">Asistencia confirmada</label>
  </div>

  <div class="col-12 form-check">
    <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" @checked(old('activo',$invitado->activo))>
    <label class="form-check-label" for="activo">Activo</label>
  </div>

  <div class="col-12">
    <button class="btn btn-primary">Actualizar</button>
    <a href="{{ route('invitados.index') }}" class="btn btn-secondary">Cancelar</a>
  </div>
</form>
@endsection
