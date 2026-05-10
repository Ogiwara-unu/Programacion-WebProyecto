@extends('layouts.app')
@section('titulo', 'Nuevo Pago')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-credit-card"></i> Nuevo Pago</h3>
    <a href="{{ route('pagos.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('pagos.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Compra</label>
                    <select name="id_compra" class="form-select" required>
                        <option value="">Seleccione...</option>
                        @foreach($compras as $c)
                            <option value="{{ $c->id_compra }}" {{ old('id_compra')==$c->id_compra?'selected':'' }}>
                                #{{ $c->id_compra }} - {{ $c->usuario->nombre ?? '-' }} | ${{ number_format($c->precio_final,2) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Método de pago</label>
                    <select name="metodo_pago" class="form-select" required>
                        <option value="">Seleccione...</option>
                        <option value="efectivo" {{ old('metodo_pago')=='efectivo'?'selected':'' }}>Efectivo</option>
                        <option value="tarjeta" {{ old('metodo_pago')=='tarjeta'?'selected':'' }}>Tarjeta</option>
                        <option value="transferencia" {{ old('metodo_pago')=='transferencia'?'selected':'' }}>Transferencia</option>
                        <option value="cheque" {{ old('metodo_pago')=='cheque'?'selected':'' }}>Cheque</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Monto</label>
                    <input type="number" step="0.01" name="monto" class="form-control" value="{{ old('monto') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="pendiente" {{ old('estado')=='pendiente'?'selected':'' }}>Pendiente</option>
                        <option value="completado" {{ old('estado')=='completado'?'selected':'' }}>Completado</option>
                        <option value="rechazado" {{ old('estado')=='rechazado'?'selected':'' }}>Rechazado</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Guardar
            </button>
        </form>
    </div>
</div>
@endsection