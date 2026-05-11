@extends('layouts.app')
@section('titulo', 'Favoritos')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-heart-fill"></i> Favoritos</h3>
    <a href="{{ route('favoritos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo Favorito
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
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Nota</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($favoritos as $favorito)
                <tr>
                    <td>{{ $favorito->id_favorito }}</td>
                    <td>{{ $favorito->usuario->nombre ?? '-' }}</td>
                    <td>{{ $favorito->vehiculo->marca ?? '-' }} {{ $favorito->vehiculo->modelo ?? '' }}</td>
                    <td>{{ $favorito->fecha_agregado }}</td>
                    <td>
                        <span class="badge {{ $favorito->estado ? 'bg-success' : 'bg-secondary' }}">
                            {{ $favorito->estado ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td>{{ $favorito->nota ?? '-' }}</td>
                    <td>
                        <a href="{{ route('favoritos.show', $favorito->id_favorito) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('favoritos.edit', $favorito->id_favorito) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('favoritos.destroy', $favorito->id_favorito) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar favorito?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">No hay favoritos registrados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection