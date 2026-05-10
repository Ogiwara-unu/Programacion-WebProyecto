@extends('layouts.app')
@section('titulo', 'Ver Pago')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-credit-card-fill"></i> Detalle del Pago</h3>
    <div>
        <a href="{{ route('pagos.edit', $pago->id_pago) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('pagos.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>
<div class="card shadow">
    <div class="card-body">
        <table class="table">
            <tr><th>ID Pago</th><td>{{ $pago->id_pago }}</td></tr>
            <tr><th>Compra</th><td>#{{ $pago->id_compra }}</td></tr>
            <tr><th>Usuario</th><td>{{ $pago->compra->usuario->nombre ?? '-' }}</td></tr>
            <tr><th>Vehículo</th><td>{{ $pago->compra->vehiculo->marca ?? '-' }} {{ $pago->compra->vehiculo->modelo ?? '' }}</td></tr>
            <tr><th>Método de Pago</th><td>{{ $pago->metodo_pago }}</td></tr>
            <tr><th>Monto</th><td>${{ number_format($pago->monto, 2) }}</td></tr>
            <tr><th>Fecha Pago</th><td>{{ $pago->fecha_pago }}</td></tr>
            <tr><th>Estado</th><td>
                <span class="badge {{ $pago->estado == 'completado' ? 'bg-success' : 'bg-warning text-dark' }}">
                    {{ $pago->estado }}
                </span>
            </td></tr>
        </table>
    </div>
</div>
@endsection