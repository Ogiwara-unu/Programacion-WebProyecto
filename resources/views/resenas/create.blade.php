@extends('layouts.app')
@section('titulo', 'Nueva Reseña')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-star"></i> Nueva Reseña</h3>
    <a href="{{ route('resenas.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('resenas.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Usuario</label>
                    <select name="id_usuario" class="form-select" required>
                        <option value="">Seleccione...</option>
                        @foreach($usuarios as $u)
                            <option value="{{ $u->id_usuario }}" {{ old('id_usuario')==$u->id_usuario?'selected':'' }}>
                                {{ $u->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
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
                    <label class="form-label">Calificación</label>
                    <select name="calificacion" class="form-select" required>
                        <option value="">Seleccione...</option>
                        @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ old('calificacion')==$i?'selected':'' }}>
                                {{ $i }} {{ str_repeat('★', $i) }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Comentario</label>
                    <textarea name="comentario" class="form-control" rows="4">{{ old('comentario') }}</textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Guardar
            </button>
        </form>
    </div>
</div>
@endsection