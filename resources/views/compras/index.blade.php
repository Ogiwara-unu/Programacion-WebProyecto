@extends('layouts.app')
@section('titulo', 'Compras')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-cart-fill"></i> Compras</h3>
    <a href="{{ route('compras.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nueva Compra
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
                    <th>Precio Final</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($compras as $compra)
                <tr>
                    <td>{{ $compra->id_compra }}</td>
                    <td>{{ $compra->usuario->nombre ?? '-' }}</td>
                    <td>{{ $compra->vehiculo->marca ?? '-' }} {{ $compra->vehiculo->modelo ?? '' }}</td>
                    <td>${{ number_format($compra->precio_final, 2) }}</td>
                    <td>{{ $compra->fecha_compra }}</td>
                    <td>
                        <span class="badge 
                            {{ $compra->estado == 'pagado' ? 'bg-success' : 
                               ($compra->estado == 'pendiente' ? 'bg-warning text-dark' : 'bg-danger') }}">
                            {{ $compra->estado }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('compras.show', $compra->id_compra) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('compras.edit', $compra->id_compra) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('compras.destroy', $compra->id_compra) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar compra?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">No hay compras registradas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection