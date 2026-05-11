@extends('layouts.app')
@section('titulo', 'Ubicaciones')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-geo-alt-fill"></i> Ubicaciones</h3>
    <a href="{{ route('ubicaciones.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nueva Ubicación
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Ciudad</th>
                    <th>País</th>
                    <th>Dirección</th>
                    <th>Código Postal</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ubicaciones as $ubicacion)
                <tr>
                    <td>{{ $ubicacion->id_ubicacion }}</td>
                    <td>{{ $ubicacion->ciudad }}</td>
                    <td>{{ $ubicacion->pais }}</td>
                    <td>{{ $ubicacion->direccion ?? '-' }}</td>
                    <td>{{ $ubicacion->codigo_postal ?? '-' }}</td>
                    <td>
                        <a href="{{ route('ubicaciones.show', $ubicacion->id_ubicacion) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('ubicaciones.edit', $ubicacion->id_ubicacion) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('ubicaciones.destroy', $ubicacion->id_ubicacion) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar ubicación?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">No hay ubicaciones registradas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection