@extends('layouts.app')
@section('titulo', 'Ver Favorito')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-heart-fill"></i> Detalle del Favorito</h3>
    <div>
        <a href="{{ route('favoritos.edit', $favorito->id_favorito) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('favoritos.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>
<div class="card shadow">
    <div class="card-body">
        <table class="table">
            <tr><th>ID</th><td>{{ $favorito->id_favorito }}</td></tr>
            <tr><th>Usuario</th><td>{{ $favorito->usuario->nombre ?? '-' }}</td></tr>
            <tr><th>Vehículo</th><td>{{ $favorito->vehiculo->marca ?? '-' }} {{ $favorito->vehiculo->modelo ?? '' }}</td></tr>
            <tr><th>Fecha Agregado</th><td>{{ $favorito->fecha_agregado }}</td></tr>
            <tr><th>Estado</th><td>
                <span class="badge {{ $favorito->estado ? 'bg-success' : 'bg-secondary' }}">
                    {{ $favorito->estado ? 'Activo' : 'Inactivo' }}
                </span>
            </td></tr>
            <tr><th>Nota</th><td>{{ $favorito->nota ?? '-' }}</td></tr>
        </table>
    </div>
</div>
@endsection