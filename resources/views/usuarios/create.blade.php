@extends('layouts.app')
@section('titulo', 'Nuevo Usuario')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-person-plus"></i> Nuevo Usuario</h3>
    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('usuarios.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo de usuario</label>
                    <select name="tipo_usuario" class="form-select" required>
                        <option value="">Seleccione...</option>
                        <option value="cliente" {{ old('tipo_usuario')=='cliente'?'selected':'' }}>Cliente</option>
                        <option value="vendedor" {{ old('tipo_usuario')=='vendedor'?'selected':'' }}>Vendedor</option>
                        <option value="admin" {{ old('tipo_usuario')=='admin'?'selected':'' }}>Admin</option>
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