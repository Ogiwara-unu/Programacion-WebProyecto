<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - AutoMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex align-items-center" style="min-height:100vh">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h5 class="card-title text-center mb-3">Crear cuenta</h5>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $e) <p class="mb-0">{{ $e }}</p> @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" value="{{ old('nombre') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirmar contraseña</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tipo de usuario</label>
                            <select name="tipo_usuario" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <option value="cliente" {{ old('tipo_usuario')=='cliente'?'selected':'' }}>Cliente</option>
                                <option value="vendedor" {{ old('tipo_usuario')=='vendedor'?'selected':'' }}>Vendedor</option>
                                <option value="admin" {{ old('tipo_usuario')=='admin'?'selected':'' }}>Admin</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Registrarse</button>
                    </form>
                    <hr>
                    <p class="text-center mb-0">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>