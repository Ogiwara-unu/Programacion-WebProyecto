@extends('layouts.app')
@section('titulo', 'Ver Ubicación')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-geo-alt-fill"></i> Detalle de Ubicación</h3>
    <div>
        <a href="{{ route('ubicaciones.edit', $ubicacion->id_ubicacion) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('ubicaciones.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-body">
        <table class="table">
            <tr><th>ID</th><td>{{ $ubicacion->id_ubicacion }}</td></tr>
            <tr><th>Ciudad</th><td>{{ $ubicacion->ciudad }}</td></tr>
            <tr><th>País</th><td>{{ $ubicacion->pais }}</td></tr>
            <tr><th>Dirección</th><td>{{ $ubicacion->direccion ?? '-' }}</td></tr>
            <tr><th>Latitud</th><td>{{ $ubicacion->latitud ?? '-' }}</td></tr>
            <tr><th>Longitud</th><td>{{ $ubicacion->longitud ?? '-' }}</td></tr>
            <tr><th>Código Postal</th><td>{{ $ubicacion->codigo_postal ?? '-' }}</td></tr>
        </table>
    </div>
</div>

@if($ubicacion->vehiculos->count())
<div class="card shadow">
    <div class="card-header bg-dark text-white">
        <i class="bi bi-car-front-fill"></i> Vehículos en esta ubicación
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr><th>ID</th><th>Marca</th><th>Modelo</th><th>Año</th><th>Estado</th></tr>
            </thead>
            <tbody>
                @foreach($ubicacion->vehiculos as $v)
                <tr>
                    <td>{{ $v->id_vehiculo }}</td>
                    <td>{{ $v->marca }}</td>
                    <td>{{ $v->modelo }}</td>
                    <td>{{ $v->anio }}</td>
                    <td>
                        <span class="badge {{ $v->estado == 'disponible' ? 'bg-success' : 'bg-danger' }}">
                            {{ $v->estado }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection