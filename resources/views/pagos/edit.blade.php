@extends('layouts.app')
@section('titulo', 'Editar Pago')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-pencil-square"></i> Editar Pago</h3>
    <a href="{{ route('pagos.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('pagos.update', $pago->id_pago) }}">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Compra</label>
                    <select name="id_compra" class="form-select" required>
                        @foreach($compras as $c)
                            <option value="{{ $c->id_compra }}" {{ $pago->id_compra==$c->id_compra?'selected':'' }}>
                                #{{ $c->id_compra }} - {{ $c->usuario->nombre ?? '-' }} | ${{ number_format($c->precio_final,2) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Método de pago</label>
                    <select name="metodo_pago" class="form-select" required>
                        <option value="efectivo" {{ $pago->metodo_pago=='efectivo'?'selected':'' }}>Efectivo</option>
                        <option value="tarjeta" {{ $pago->metodo_pago=='tarjeta'?'selected':'' }}>Tarjeta</option>
                        <option value="transferencia" {{ $pago->metodo_pago=='transferencia'?'selected':'' }}>Transferencia</option>
                        <option value="cheque" {{ $pago->metodo_pago=='cheque'?'selected':'' }}>Cheque</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Monto</label>
                    <input type="number" step="0.01" name="monto" class="form-control" value="{{ old('monto', $pago->monto) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="pendiente" {{ $pago->estado=='pendiente'?'selected':'' }}>Pendiente</option>
                        <option value="completado" {{ $pago->estado=='completado'?'selected':'' }}>Completado</option>
                        <option value="rechazado" {{ $pago->estado=='rechazado'?'selected':'' }}>Rechazado</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-warning">
                <i class="bi bi-save"></i> Actualizar
            </button>
        </form>
    </div>
</div>
@endsection