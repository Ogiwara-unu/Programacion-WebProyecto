@extends('layouts.app')
@section('titulo', 'Editar Compra')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-pencil-square"></i> Editar Compra</h3>
    <a href="{{ route('compras.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('compras.update', $compra->id_compra) }}">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Usuario</label>
                    <select name="id_usuario" class="form-select" required>
                        @foreach($usuarios as $u)
                            <option value="{{ $u->id_usuario }}" {{ $compra->id_usuario==$u->id_usuario?'selected':'' }}>
                                {{ $u->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Vehículo</label>
                    <select name="id_vehiculo" class="form-select" required>
                        @foreach($vehiculos as $v)
                            <option value="{{ $v->id_vehiculo }}" {{ $compra->id_vehiculo==$v->id_vehiculo?'selected':'' }}>
                                {{ $v->marca }} {{ $v->modelo }} ({{ $v->anio }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Precio Final</label>
                    <input type="number" step="0.01" name="precio_final" class="form-control" value="{{ old('precio_final', $compra->precio_final) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="pendiente" {{ $compra->estado=='pendiente'?'selected':'' }}>Pendiente</option>
                        <option value="pagado" {{ $compra->estado=='pagado'?'selected':'' }}>Pagado</option>
                        <option value="cancelado" {{ $compra->estado=='cancelado'?'selected':'' }}>Cancelado</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-warning">
                <i class="bi bi-save"></i> Actualizar
            </button>
        </form>
    </div>
</div>
@endsection