@extends('layouts.app')
@section('titulo', 'Ver Imagen')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-image"></i> Detalle de Imagen</h3>
    <div>
        <a href="{{ route('imagenes.edit', $imagen->id_imagen) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('imagenes.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>
<div class="card shadow">
    <div class="card-body">
        <div class="row">
            <div class="col-md-5 text-center">
                <img src="{{ $imagen->url_imagen }}" alt="imagen"
                     class="img-fluid rounded shadow"
                     style="max-height:300px;object-fit:cover;"
                     onerror="this.src='https://via.placeholder.com/300x200?text=Sin+imagen'">
            </div>
            <div class="col-md-7">
                <table class="table">
                    <tr><th>ID</th><td>{{ $imagen->id_imagen }}</td></tr>
                    <tr><th>Vehículo</th><td>{{ $imagen->vehiculo->marca ?? '-' }} {{ $imagen->vehiculo->modelo ?? '' }}</td></tr>
                    <tr><th>URL</th><td><a href="{{ $imagen->url_imagen }}" target="_blank">{{ Str::limit($imagen->url_imagen, 50) }}</a></td></tr>
                    <tr><th>Descripción</th><td>{{ $imagen->descripcion ?? '-' }}</td></tr>
                    <tr><th>Orden</th><td>{{ $imagen->orden }}</td></tr>
                    <tr><th>Fecha Subida</th><td>{{ $imagen->fecha_subida }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection