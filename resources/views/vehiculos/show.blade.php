@extends('layouts.app')
@section('titulo', 'Ver Vehículo')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-car-front-fill"></i> Detalle del Vehículo</h3>
    <div>
        <a href="{{ route('vehiculos.edit', $vehiculo->id_vehiculo) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Volver
        </a>
    </div>
</div>
<div class="card shadow mb-4">
    <div class="card-body">
        <table class="table">
            <tr><th>ID</th><td>{{ $vehiculo->id_vehiculo }}</td></tr>
            <tr><th>Marca</th><td>{{ $vehiculo->marca }}</td></tr>
            <tr><th>Modelo</th><td>{{ $vehiculo->modelo }}</td></tr>
            <tr><th>Año</th><td>{{ $vehiculo->anio }}</td></tr>
            <tr><th>Precio</th><td>${{ number_format($vehiculo->precio, 2) }}</td></tr>
            <tr><th>Descripción</th><td>{{ $vehiculo->descripcion ?? '-' }}</td></tr>
            <tr><th>Vendedor</th><td>{{ $vehiculo->vendedor->nombre ?? '-' }}</td></tr>
            <tr><th>Ubicación</th><td>{{ $vehiculo->ubicacion ? $vehiculo->ubicacion->ciudad.', '.$vehiculo->ubicacion->pais : '-' }}</td></tr>
            <tr><th>Estado</th><td>
                <span class="badge {{ $vehiculo->estado == 'disponible' ? 'bg-success' : 'bg-danger' }}">
                    {{ $vehiculo->estado }}
                </span>
            </td></tr>
            <tr><th>Fecha Publicación</th><td>{{ $vehiculo->fecha_publicacion }}</td></tr>
        </table>
    </div>
</div>

@if($vehiculo->imagenes->count())
<div class="card shadow mb-4">
    <div class="card-header bg-dark text-white">Imágenes</div>
    <div class="card-body">
        <div class="row">
            @foreach($vehiculo->imagenes as $img)
            <div class="col-md-3 mb-2">
                <img src="{{ $img->url_imagen }}" class="img-fluid rounded" alt="{{ $img->descripcion }}">
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@if($vehiculo->resenas->count())
<div class="card shadow">
    <div class="card-header bg-dark text-white">Reseñas</div>
    <div class="card-body">
        @foreach($vehiculo->resenas as $resena)
        <div class="border-bottom pb-2 mb-2">
            <strong>{{ $resena->usuario->nombre ?? '-' }}</strong>
            <span class="text-warning">{{ str_repeat('★', $resena->calificacion) }}</span>
            <p class="mb-0">{{ $resena->comentario }}</p>
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection