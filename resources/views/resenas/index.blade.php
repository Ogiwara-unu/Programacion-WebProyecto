@extends('layouts.app')
@section('titulo', 'Reseñas')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-star-fill"></i> Reseñas</h3>
    <a href="{{ route('resenas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nueva Reseña
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Vehículo</th>
                    <th>Calificación</th>
                    <th>Comentario</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($resenas as $resena)
                <tr>
                    <td>{{ $resena->id_resena }}</td>
                    <td>{{ $resena->usuario->nombre ?? '-' }}</td>
                    <td>{{ $resena->vehiculo->marca ?? '-' }} {{ $resena->vehiculo->modelo ?? '' }}</td>
                    <td>
                        <span class="text-warning">
                            {{ str_repeat('★', $resena->calificacion) }}{{ str_repeat('☆', 5 - $resena->calificacion) }}
                        </span>
                    </td>
                    <td>{{ Str::limit($resena->comentario, 50) }}</td>
                    <td>{{ $resena->fecha }}</td>
                    <td>
                        <a href="{{ route('resenas.show', $resena->id_resena) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('resenas.edit', $resena->id_resena) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('resenas.destroy', $resena->id_resena) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar reseña?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">No hay reseñas registradas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection