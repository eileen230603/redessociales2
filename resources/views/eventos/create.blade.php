@extends('layouts.app')
@section('content')
<h3>Nuevo Evento</h3>
<form action="{{ route('eventos.store') }}" method="POST" class="row g-3">
  @csrf

  <div class="col-md-8">
    <label class="form-label">Título</label>
    <input name="titulo" value="{{ old('titulo') }}" class="form-control">
    @error('titulo')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Tipo de evento</label>
    <input name="tipo_evento" value="{{ old('tipo_evento') }}" class="form-control">
    @error('tipo_evento')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Fecha/hora inicio</label>
    <input type="datetime-local" name="f_inicio" value="{{ old('f_inicio') }}" class="form-control">
    @error('f_inicio')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">Fecha/hora fin</label>
    <input type="datetime-local" name="f_final" value="{{ old('f_final') }}" class="form-control">
    @error('f_final')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-4">
    <label class="form-label">ONG</label>
    <select name="ong_id" class="form-select">
  @foreach($ongs as $ong)
    <option value="{{ $ong->id_usuario }}" @selected(old('ong_id') == $ong->id_usuario)>
      {{ $ong->nombre }}
    </option>
  @endforeach
</select>
@error('ong_id') <div class="text-danger">{{ $message }}</div> @enderror

  </div>

  <div class="col-md-12">
    <label class="form-label">Ubicación</label>
    <input name="locacion" value="{{ old('locacion') }}" class="form-control">
    @error('locacion')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-md-12">
    <label class="form-label">Descripción</label>
    <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion') }}</textarea>
    @error('descripcion')<div class="text-danger">{{ $message }}</div>@enderror
  </div>

  <div class="col-12">
    <button class="btn btn-primary">Guardar</button>
    <a href="{{ route('eventos.index') }}" class="btn btn-secondary">Cancelar</a>
  </div>
</form>
@endsection
