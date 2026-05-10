@extends('layouts.app')
@section('titulo', 'Editar Usuario')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-pencil-square"></i> Editar Usuario</h3>
    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('usuarios.update', $usuario->id_usuario) }}">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $usuario->nombre) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $usuario->email) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nueva contraseña <small class="text-muted">(dejar vacío para no cambiar)</small></label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $usuario->telefono) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo de usuario</label>
                    <select name="tipo_usuario" class="form-select" required>
                        <option value="cliente" {{ $usuario->tipo_usuario=='cliente'?'selected':'' }}>Cliente</option>
                        <option value="vendedor" {{ $usuario->tipo_usuario=='vendedor'?'selected':'' }}>Vendedor</option>
                        <option value="admin" {{ $usuario->tipo_usuario=='admin'?'selected':'' }}>Admin</option>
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