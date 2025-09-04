@extends('layouts.app')
@section('content')
<h3>Nueva ONG</h3>
<form action="{{ route('ongs.store') }}" method="POST" class="row g-3">
  @csrf

  <div class="col-md-4">
    <label class="form-label">Usuario (ID)</label>
    <select name="id_usuario" class="form-select">
  @foreach($usuarios as $u)
    <option value="{{ $u->id_usuario }}" @selected(old('id_usuario') == $u->id_usuario)>
      {{ $u->nombre_usuario }} (ID {{ $u->id_usuario }})
    </option>
  @endforeach
</select>
@error('id_usuario') <div class="text-danger">{{ $message }}</div> @enderror

  </div>

  <div class="col-md-8">
    <label class="form-label">Nombre ONG</label>
    <input name="nombre_ong" value="{{ old('nombre_ong') }}" class="form-control">
    @error('nombre_ong')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">NIT</label>
    <input name="NIT" value="{{ old('NIT') }}" class="form-control">
    @error('NIT')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Teléfono</label>
    <input name="telefono" value="{{ old('telefono') }}" class="form-control">
    @error('telefono')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Sitio web</label>
    <input name="sitio_web" value="{{ old('sitio_web') }}" class="form-control">
    @error('sitio_web')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-8">
    <label class="form-label">Dirección</label>
    <input name="direccion" value="{{ old('direccion') }}" class="form-control">
    @error('direccion')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-12">
    <label class="form-label">Descripción</label>
    <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
    @error('descripcion')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-12 form-check">
    <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" {{ old('activo',1) ? 'checked' : '' }}>
    <label class="form-check-label" for="activo">Activo</label>
  </div>

  <div class="col-12">
    <button class="btn btn-primary">Guardar</button>
    <a href="{{ route('ongs.index') }}" class="btn btn-secondary">Cancelar</a>
  </div>
</form>
@endsection
