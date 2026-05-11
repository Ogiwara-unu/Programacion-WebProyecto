@extends('layouts.app')
@section('titulo', 'Nueva Ubicación')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-geo-alt"></i> Nueva Ubicación</h3>
    <a href="{{ route('ubicaciones.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('ubicaciones.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" class="form-control" value="{{ old('ciudad') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">País</label>
                    <input type="text" name="pais" class="form-control" value="{{ old('pais') }}" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direccion" class="form-control" value="{{ old('direccion') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Latitud</label>
                    <input type="number" step="0.000001" name="latitud" class="form-control" value="{{ old('latitud') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Longitud</label>
                    <input type="number" step="0.000001" name="longitud" class="form-control" value="{{ old('longitud') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Código Postal</label>
                    <input type="text" name="codigo_postal" class="form-control" value="{{ old('codigo_postal') }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Guardar
            </button>
        </form>
    </div>
</div>
@endsection