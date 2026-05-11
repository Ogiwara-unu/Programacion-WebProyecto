@extends('layouts.app')
@section('titulo', 'Imágenes de Vehículos')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-images"></i> Imágenes de Vehículos</h3>
    <a href="{{ route('imagenes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nueva Imagen
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Vehículo</th>
                    <th>Preview</th>
                    <th>Descripción</th>
                    <th>Orden</th>
                    <th>Fecha Subida</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($imagenes as $imagen)
                <tr>
                    <td>{{ $imagen->id_imagen }}</td>
                    <td>{{ $imagen->vehiculo->marca ?? '-' }} {{ $imagen->vehiculo->modelo ?? '' }}</td>
                    <td>
                        <img src="{{ $imagen->url_imagen }}" alt="preview"
                             style="width:60px;height:45px;object-fit:cover;border-radius:4px;"
                             onerror="this.src='https://via.placeholder.com/60x45?text=N/A'">
                    </td>
                    <td>{{ Str::limit($imagen->descripcion, 40) ?? '-' }}</td>
                    <td>{{ $imagen->orden }}</td>
                    <td>{{ $imagen->fecha_subida }}</td>
                    <td>
                        <a href="{{ route('imagenes.show', $imagen->id_imagen) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('imagenes.edit', $imagen->id_imagen) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('imagenes.destroy', $imagen->id_imagen) }}" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar imagen?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">No hay imágenes registradas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection