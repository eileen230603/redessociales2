@extends('layouts.app')
@section('content')
<h3>Nuevo Invitado</h3>
<form action="{{ route('invitados.store') }}" method="POST" class="row g-3">
  @csrf

  <div class="col-md-6">
    <label class="form-label">Evento</label>
    <select name="evento_id" class="form-select">
  @foreach($eventos as $ev)
    <option value="{{ $ev->evento_id }}" @selected(old('evento_id') == $ev->evento_id)>
      {{ $ev->titulo }}
    </option>
  @endforeach
</select>
@error('evento_id') <div class="text-danger">{{ $message }}</div> @enderror

  </div>

  <div class="col-md-6">
    <label class="form-label">Nombre</label>
    <input name="nombre" value="{{ old('nombre') }}" class="form-control">
    @error('nombre')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" value="{{ old('email') }}" class="form-control">
    @error('email')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">Carnet</label>
    <input name="carnet" value="{{ old('carnet') }}" class="form-control">
    @error('carnet')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-6">
    <label class="form-label">Número</label>
    <input name="numero" value="{{ old('numero') }}" class="form-control">
    @error('numero')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-3">
    <label class="form-label">Tipo invitado</label>
    <select name="tipo_invitado" class="form-select">
      @foreach(['Ponente','Voluntario','Asistente','Prensa'] as $t)
        <option value="{{ $t }}" @selected(old('tipo_invitado')==$t)>{{ $t }}</option>
      @endforeach
    </select>
    @error('tipo_invitado')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-3 form-check mt-4">
    <input type="checkbox" class="form-check-input" id="asistencia" name="asistencia" value="1" {{ old('asistencia') ? 'checked' : '' }}>
    <label class="form-check-label" for="asistencia">Asistencia confirmada</label>
  </div>

  <div class="col-12 form-check">
    <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" {{ old('activo',1) ? 'checked' : '' }}>
    <label class="form-check-label" for="activo">Activo</label>
  </div>

  <div class="col-12">
    <button class="btn btn-primary">Guardar</button>
    <a href="{{ route('invitados.index') }}" class="btn btn-secondary">Cancelar</a>
  </div>
</form>
@endsection
