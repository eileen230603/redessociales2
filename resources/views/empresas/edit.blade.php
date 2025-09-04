@extends('layouts.app')
@section('content')
<h3>Editar Empresa</h3>
<form action="{{ route('empresas.update',$empresa) }}" method="POST" class="row g-3">
  @csrf @method('PUT')

  <div class="col-md-4">
    <label class="form-label">ID Usuario (PK)</label>
    <input class="form-control" value="{{ $empresa->id_usuario }}" disabled>
    <div class="form-text">No se puede cambiar.</div>
  </div>

  <div class="col-md-8">
    <label class="form-label">Nombre Empresa</label>
    <input name="nombre_empresa" value="{{ old('nombre_empresa',$empresa->nombre_empresa) }}" class="form-control">
    @error('nombre_empresa')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">NIT</label>
    <input name="NIT" value="{{ old('NIT',$empresa->NIT) }}" class="form-control">
    @error('NIT')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Teléfono</label>
    <input name="telefono" value="{{ old('telefono',$empresa->telefono) }}" class="form-control">
    @error('telefono')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Sitio web</label>
    <input name="sitio_web" value="{{ old('sitio_web',$empresa->sitio_web) }}" class="form-control">
    @error('sitio_web')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-8">
    <label class="form-label">Dirección</label>
    <input name="direccion" value="{{ old('direccion',$empresa->direccion) }}" class="form-control">
    @error('direccion')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-12">
    <label class="form-label">Descripción</label>
    <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion',$empresa->descripcion) }}</textarea>
    @error('descripcion')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-12 form-check">
    <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" @checked(old('activo',$empresa->activo))>
    <label class="form-check-label" for="activo">Activo</label>
  </div>

  <div class="col-12">
    <button class="btn btn-primary">Actualizar</button>
    <a href="{{ route('empresas.index') }}" class="btn btn-secondary">Cancelar</a>
  </div>
</form>
@endsection
