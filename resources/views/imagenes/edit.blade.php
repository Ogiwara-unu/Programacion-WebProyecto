@extends('layouts.app')
@section('titulo', 'Editar Imagen')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-pencil-square"></i> Editar Imagen</h3>
    <a href="{{ route('imagenes.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('imagenes.update', $imagen->id_imagen) }}">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Vehículo</label>
                    <select name="id_vehiculo" class="form-select" required>
                        @foreach($vehiculos as $v)
                            <option value="{{ $v->id_vehiculo }}" {{ $imagen->id_vehiculo==$v->id_vehiculo?'selected':'' }}>
                                {{ $v->marca }} {{ $v->modelo }} ({{ $v->anio }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Orden</label>
                    <input type="number" name="orden" class="form-control" value="{{ old('orden', $imagen->orden) }}">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">URL de la imagen</label>
                    <input type="text" name="url_imagen" id="url_imagen" class="form-control"
                           value="{{ old('url_imagen', $imagen->url_imagen) }}" required>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Vista previa actual</label><br>
                    <img id="preview_img" src="{{ $imagen->url_imagen }}" alt="preview"
                         style="max-width:300px;max-height:200px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Descripción</label>
                    <input type="text" name="descripcion" class="form-control" value="{{ old('descripcion', $imagen->descripcion) }}">
                </div>
            </div>
            <button type="submit" class="btn btn-warning">
                <i class="bi bi-save"></i> Actualizar
            </button>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('js/imagenes.js') }}"></script>
@endpush