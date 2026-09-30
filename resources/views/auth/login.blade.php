<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow">
                    <div class="card-body p-4">
                        <h2 class="text-center mb-4">
                            Iniciar sesión
                        </h2>
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif
                        <form method="POST" action="{{ route('login.procesar') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="correo" class="form-label">
                                    Correo
                                </label>
                                <input type="email" class="form-control" id="correo" name="correo" value="{{ old('correo') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="contrasenna" class="form-label">
                                    Contraseña
                                </label>
                                <input type="password" class="form-control" id="contrasenna" name="contrasenna"required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                Ingresar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
