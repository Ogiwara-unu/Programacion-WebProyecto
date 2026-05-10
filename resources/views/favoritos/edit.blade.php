@extends('layouts.app')
@section('titulo', 'Editar Favorito')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-pencil-square"></i> Editar Favorito</h3>
    <a href="{{ route('favoritos.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('favoritos.update', $favorito->id_favorito) }}">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Usuario</label>
                    <select name="id_usuario" class="form-select" required>
                        @foreach($usuarios as $u)
                            <option value="{{ $u->id_usuario }}" {{ $favorito->id_usuario==$u->id_usuario?'selected':'' }}>
                                {{ $u->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Vehículo</label>
                    <select name="id_vehiculo" class="form-select" required>
                        @foreach($vehiculos as $v)
                            <option value="{{ $v->id_vehiculo }}" {{ $favorito->id_vehiculo==$v->id_vehiculo?'selected':'' }}>
                                {{ $v->marca }} {{ $v->modelo }} ({{ $v->anio }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="1" {{ $favorito->estado?'selected':'' }}>Activo</option>
                        <option value="0" {{ !$favorito->estado?'selected':'' }}>Inactivo</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nota</label>
                    <input type="text" name="nota" class="form-control" value="{{ old('nota', $favorito->nota) }}">
                </div>
            </div>
            <button type="submit" class="btn btn-warning">
                <i class="bi bi-save"></i> Actualizar
            </button>
        </form>
    </div>
</div>
@endsection