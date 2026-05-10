@extends('layouts.app')
@section('titulo', 'Favoritos')
@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3><i class="bi bi-heart-fill"></i> Favoritos</h3>
    <a href="{{ route('favoritos.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo Favorito
    </a>
</div>
<div class="card shadow">
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Vehículo</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Nota</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($favoritos as $favorito)
                <tr>
                    <td>{{ $favorito->id_favorito }}</td>
                    <td>{{ $favorito->usuario->nombre ?? '-' }}</td>
                    <td>{{ $favorito->vehiculo->marca ?? '-' }} {{ $favorito->vehiculo->modelo ?? '' }}</td>
                    <td>{{ $favorito->fecha_agregado }}</td>
                    <td>
                        <span class="badge {{ $favorito->estado ? 'bg-success' : 'bg-secondary' }}">
                            {{ $favorito->estado ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td>{{ $favorito->nota ?? '-' }}</td>