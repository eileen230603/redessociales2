@extends('layouts.app')
@section('content')
<h3>Crear usuario</h3>
<form method="POST" action="{{ route('usuarios.store') }}" class="row g-3">
  @csrf
  <div class="col-md-6">
    <label class="form-label">Nombre de usuario</label>
    <input name="nombre_usuario" value="{{ old('nombre_usuario') }}" class="form-control">
    @error('nombre_usuario')<div class="text-danger">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label">Correo</label>
    <input type="email" name="correo_electronico" value="{{ old('correo_electronico') }}" class="form-control">
    @error('correo_electronico')<div class="text-danger">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label">Contraseña</label>
    <input type="password" name="contrasena" class="form-control">
    @error('contrasena')<div class="text-danger">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-6">
    <label class="form-label">Tipo de usuario</label>
    <select name="tipo_usuario" class="form-select">
      @foreach(['Super admin','Integrante externo','ONG','Empresa'] as $t)
        <option value="{{ $t }}" @selected(old('tipo_usuario')===$t)>{{ $t }}</option>
      @endforeach
    </select>
    @error('tipo_usuario')<div class="text-danger">{{ $message }}</div>@enderror
  </div>
  <div class="col-12">
    <div class="form-check">
      <input class="form-check-input" type="checkbox" name="activo" value="1" {{ old('activo',1)?'checked':'' }}>
      <label class="form-check-label">Activo</label>
    </div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Guardar</button>
    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
  </div>
</form>
@endsection
