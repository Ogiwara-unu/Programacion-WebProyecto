@extends('layouts.app')
@section('titulo', 'Pagos')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-credit-card-fill"></i> Pagos</h3>
    <a href="{{ route('pagos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo Pago
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Compra</th>
                    <th>Método</th>
                    <th>Monto</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pagos as $pago)
                <tr>
                    <td>{{ $pago->id_pago }}</td>
                    <td>#{{ $pago->id_compra }}</td>
                    <td>{{ $pago->metodo_pago }}</td>
                    <td>${{ number_format($pago->monto, 2) }}</td>
                    <td>{{ $pago->fecha_pago }}</td>
                    <td>
                        <span class="badge {{ $pago->estado == 'completado' ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $pago->estado }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('pagos.show', $pago->id_pago) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('pagos.edit', $pago->id_pago) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('pagos.destroy', $pago->id_pago) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar pago?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">No hay pagos registrados</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection