@extends('layouts.app')
@section('titulo', 'Vehículos')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-car-front-fill"></i> Vehículos</h3>
    <a href="{{ route('vehiculos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo Vehículo
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Año</th>
                    <th>Precio</th>
                    <th>Vendedor</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehiculos as $vehiculo)
                <tr>
                    <td>{{ $vehiculo->id_vehiculo }}</td>
                    <td>{{ $vehiculo->marca }}</td>
                    <td>{{ $vehiculo->modelo }}</td>
                    <td>{{ $vehiculo->anio }}</td>
                    <td>${{ number_format($vehiculo->precio, 2) }}</td>
                    <td>{{ $vehiculo->vendedor->nombre ?? '-' }}</td>
                    <td>
                        <span class="badge {{ $vehiculo->estado == 'disponible' ? 'bg-success' : 'bg-danger' }}">
                            {{ $vehiculo->estado }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('vehiculos.show', $vehiculo->id_vehiculo) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('vehiculos.edit', $vehiculo->id_vehiculo) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('vehiculos.destroy', $vehiculo->id_vehiculo) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar vehículo?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted">No hay vehículos registrados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection