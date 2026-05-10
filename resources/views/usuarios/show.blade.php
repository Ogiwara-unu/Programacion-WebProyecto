@extends('layouts.app')
@section('titulo', 'Ver Usuario')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-person-circle"></i> Detalle del Usuario</h3>
    <div>
        <a href="{{ route('usuarios.edit', $usuario->id_usuario) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>
<div class="card shadow">
    <div class="card-body">
        <table class="table">
            <tr><th>ID</th><td>{{ $usuario->id_usuario }}</td></tr>
            <tr><th>Nombre</th><td>{{ $usuario->nombre }}</td></tr>
            <tr><th>Email</th><td>{{ $usuario->email }}</td></tr>
            <tr><th>Teléfono</th><td>{{ $usuario->telefono ?? '-' }}</td></tr>
            <tr><th>Tipo</th><td>
                <span class="badge 
                    {{ $usuario->tipo_usuario == 'admin' ? 'bg-danger' : 
                       ($usuario->tipo_usuario == 'vendedor' ? 'bg-warning text-dark' : 'bg-success') }}">
                    {{ $usuario->tipo_usuario }}
                </span>
            </td></tr>
            <tr><th>Fecha Registro</th><td>{{ $usuario->fecha_registro }}</td></tr>
        </table>
    </div>
</div>
@endsection