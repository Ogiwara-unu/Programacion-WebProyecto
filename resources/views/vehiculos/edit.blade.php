@extends('layouts.app')
@section('titulo', 'Editar Vehículo')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-pencil-square"></i> Editar Vehículo</h3>
    <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('vehiculos.update', $vehiculo->id_vehiculo) }}">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Marca</label>
                    <input type="text" name="marca" class="form-control" value="{{ old('marca', $vehiculo->marca) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Modelo</label>
                    <input type="text" name="modelo" class="form-control" value="{{ old('modelo', $vehiculo->modelo) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Año</label>
                    <input type="number" name="anio" class="form-control" value="{{ old('anio', $vehiculo->anio) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" name="precio" class="form-control" value="{{ old('precio', $vehiculo->precio) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="disponible" {{ $vehiculo->estado=='disponible'?'selected':'' }}>Disponible</option>
                        <option value="vendido" {{ $vehiculo->estado=='vendido'?'selected':'' }}>Vendido</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Vendedor</label>
                    <select name="id_vendedor" class="form-select" required>
                        @foreach($vendedores as $v)
                            <option value="{{ $v->id_usuario }}" {{ $vehiculo->id_vendedor==$v->id_usuario?'selected':'' }}>
                                {{ $v->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Ubicación</label>
                    <select name="id_ubicacion" class="form-select">
                        <option value="">Sin ubicación</option>
                        @foreach($ubicaciones as $u)
                            <option value="{{ $u->id_ubicacion }}" {{ $vehiculo->id_ubicacion==$u->id_ubicacion?'selected':'' }}>
                                {{ $u->ciudad }}, {{ $u->pais }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $vehiculo->descripcion) }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-warning">
                <i class="bi bi-save"></i> Actualizar
            </button>
        </form>
    </div>
</div>
@endsection