<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoMarket - @yield('titulo', 'Inicio')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            <i class="bi bi-car-front-fill"></i> AutoMarket
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('usuarios.index') }}">Usuarios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('vehiculos.index') }}">Vehículos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('imagenes.index') }}">Imágenes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('compras.index') }}">Compras</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pagos.index') }}">Pagos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('favoritos.index') }}">Favoritos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('resenas.index') }}">Reseñas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('ubicaciones.index') }}">Ubicaciones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('historial') }}">Historial</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-warning" href="/uso-vue">Uso de Vue</a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    <i class="bi bi-person-circle"></i>
                    {{ Auth::guard('web')->user()->nombre ?? 'Usuario' }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="container mt-4">

    {{-- Mensajes de éxito --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Mensajes de error --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('contenido')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>