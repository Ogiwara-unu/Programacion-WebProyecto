@extends('layouts.app')
@section('titulo', 'Ver Reseña')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-star-fill"></i> Detalle de Reseña</h3>
    <div>
        <a href="{{ route('resenas.edit', $resena->id_resena) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('resenas.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>
<div class="card shadow">
    <div class="card-body">
        <table class="table">
            <tr><th>ID</th><td>{{ $resena->id_resena }}</td></tr>
            <tr><th>Usuario</th><td>{{ $resena->usuario->nombre ?? '-' }}</td></tr>
            <tr><th>Vehículo</th><td>{{ $resena->vehiculo->marca ?? '-' }} {{ $resena->vehiculo->modelo ?? '' }}</td></tr>
            <tr><th>Calificación</th><td>
                <span class="text-warning fs-5">
                    {{ str_repeat('★', $resena->calificacion) }}{{ str_repeat('☆', 5 - $resena->calificacion) }}
                </span>
                ({{ $resena->calificacion }}/5)
            </td></tr>
            <tr><th>Comentario</th><td>{{ $resena->comentario ?? '-' }}</td></tr>
            <tr><th>Fecha</th><td>{{ $resena->fecha }}</td></tr>
        </table>
    </div>
</div>
@endsection