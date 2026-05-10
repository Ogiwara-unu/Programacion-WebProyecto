@extends('layouts.app')
@section('titulo', 'Dashboard')
@section('contenido')
<div class="row">
    <div class="col-12">
        <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h2>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('usuarios.index') }}" class="text-decoration-none">
            <div class="card text-white bg-primary shadow">
                <div class="card-body text-center">
                    <i class="bi bi-people-fill fs-1"></i>
                    <h5 class="mt-2">Usuarios</h5>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('vehiculos.index') }}" class="text-decoration-none">
            <div class="card text-white bg-success shadow">
                <div class="card-body text-center">
                    <i class="bi bi-car-front-fill fs-1"></i>
                    <h5 class="mt-2">Vehículos</h5>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('compras.index') }}" class="text-decoration-none">
            <div class="card text-white bg-warning shadow">
                <div class="card-body text-center">
                    <i class="bi bi-cart-fill fs-1"></i>
                    <h5 class="mt-2">Compras</h5>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('pagos.index') }}" class="text-decoration-none">
            <div class="card text-white bg-danger shadow">
                <div class="card-body text-center">
                    <i class="bi bi-credit-card-fill fs-1"></i>
                    <h5 class="mt-2">Pagos</h5>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('favoritos.index') }}" class="text-decoration-none">
            <div class="card text-white bg-info shadow">
                <div class="card-body text-center">
                    <i class="bi bi-heart-fill fs-1"></i>
                    <h5 class="mt-2">Favoritos</h5>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('resenas.index') }}" class="text-decoration-none">
            <div class="card text-white bg-secondary shadow">
                <div class="card-body text-center">
                    <i class="bi bi-star-fill fs-1"></i>
                    <h5 class="mt-2">Reseñas</h5>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('ubicaciones.index') }}" class="text-decoration-none">
            <div class="card text-white bg-dark shadow">
                <div class="card-body text-center">
                    <i class="bi bi-geo-alt-fill fs-1"></i>
                    <h5 class="mt-2">Ubicaciones</h5>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3 mb-3">
        <a href="{{ route('historial') }}" class="text-decoration-none">
            <div class="card text-white bg-dark shadow">
                <div class="card-body text-center">
                    <i class="bi bi-clock-history fs-1"></i>
                    <h5 class="mt-2">Historial</h5>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection