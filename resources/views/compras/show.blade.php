@extends('layouts.app')
@section('titulo', 'Ver Compra')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-cart-fill"></i> Detalle de Compra</h3>
    <div>
        <a href="{{ route('compras.edit', $compra->id_compra) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('compras.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-body">
        <table class="table">
            <tr><th>ID Compra</th><td>{{ $compra->id_compra }}</td></tr>
            <tr><th>Usuario</th><td>{{ $compra->usuario->nombre ?? '-' }}</td></tr>
            <tr><th>Vehículo</th><td>{{ $compra->vehiculo->marca ?? '-' }} {{ $compra->vehiculo->modelo ?? '' }}</td></tr>
            <tr><th>Precio Final</th><td>${{ number_format($compra->precio_final, 2) }}</td></tr>
            <tr><th>Fecha Compra</th><td>{{ $compra->fecha_compra }}</td></tr>
            <tr><th>Estado</th><td>
                <span class="badge 
                    {{ $compra->estado == 'pagado' ? 'bg-success' : 
                       ($compra->estado == 'pendiente' ? 'bg-warning text-dark' : 'bg-danger') }}">
                    {{ $compra->estado }}
                </span>
            </td></tr>
        </table>
    </div>
</div>

@if($compra->pagos->count())
<div class="card shadow">
    <div class="card-header bg-dark text-white"><i class="bi bi-credit-card"></i> Pagos asociados</div>
    <div class="card-body">
        <table class="table table-striped">
            <thead><tr><th>ID</th><th>Método</th><th>Monto</th><th>Fecha</th><th>Estado</th></tr></thead>
            <tbody>
                @foreach($compra->pagos as $pago)
                <tr>
                    <td>{{ $pago->id_pago }}</td>
                    <td>{{ $pago->metodo_pago }}</td>
                    <td>${{ number_format($pago->monto, 2) }}</td>
                    <td>{{ $pago->fecha_pago }}</td>
                    <td>{{ $pago->estado }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection