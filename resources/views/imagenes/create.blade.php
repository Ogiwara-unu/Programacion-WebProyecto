@extends('layouts.app')
@section('titulo', 'Nueva Imagen')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-image"></i> Nueva Imagen</h3>
    <a href="{{ route('imagenes.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('imagenes.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Vehículo</label>
                    <select name="id_vehiculo" class="form-select" required>
                        <option value="">Seleccione...</option>
                        @foreach($vehiculos as $v)
                            <option value="{{ $v->id_vehiculo }}" {{ old('id_vehiculo')==$v->id_vehiculo?'selected':'' }}>
                                {{ $v->marca }} {{ $v->modelo }} ({{ $v->anio }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Orden</label>
                    <input type="number" name="orden" class="form-control" value="{{ old('orden', 0) }}">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">URL de la imagen</label>
                    <input type="text" name="url_imagen" id="url_imagen" class="form-control"
                           value="{{ old('url_imagen') }}" required
                           placeholder="https://ejemplo.com/imagen.jpg">
                </div>
                <div class="col-12 mb-3" id="preview_container" style="display:none;">
                    <label class="form-label">Vista previa</label><br>
                    <img id="preview_img" src="" alt="preview"
                         style="max-width:300px;max-height:200px;object-fit:cover;border-radius:8px;border:1px solid #ddd;">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Descripción</label>
                    <input type="text" name="descripcion" class="form-control" value="{{ old('descripcion') }}">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Guardar
            </button>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('resources/js/imagenes.js') }}"></script>
@endpush