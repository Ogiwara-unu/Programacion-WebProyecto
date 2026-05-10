@extends('layouts.app')
@section('titulo', 'Nueva Compra')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-cart-plus"></i> Nueva Compra</h3>
    <a href="{{ route('compras.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('compras.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Usuario</label>
                    <select name="id_usuario" class="form-select" required>
                        <option value="">Seleccione...</option>
                        @foreach($usuarios as $u)
                            <option value="{{ $u->id_usuario }}" {{ old('id_usuario')==$u->id_usuario?'selected':'' }}>
                                {{ $u->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Vehículo disponible</label>
                    <select name="id_vehiculo" class="form-select" required>
                        <option value="">Seleccione...</option>
                        @foreach($vehiculos as $v)
                            <option value="{{ $v->id_vehiculo }}" {{ old('id_vehiculo')==$v->id_vehiculo?'selected':'' }}>
                                {{ $v->marca }} {{ $v->modelo }} ({{ $v->anio }}) - ${{ number_format($v->precio,2) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Precio Final</label>
                    <input type="number" step="0.01" name="precio_final" class="form-control" value="{{ old('precio_final') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="pendiente" {{ old('estado')=='pendiente'?'selected':'' }}>Pendiente</option>
                        <option value="pagado" {{ old('estado')=='pagado'?'selected':'' }}>Pagado</option>
                        <option value="cancelado" {{ old('estado')=='cancelado'?'selected':'' }}>Cancelado</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Guardar
            </button>
        </form>
    </div>
</div>
@endsection