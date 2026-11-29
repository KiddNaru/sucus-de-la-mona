
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | Suculentas de la Mona</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5">

                <div class="card shadow">
                    <div class="card-body p-4">

                        <h5 class="text-center text-success mb-3">
                            Suculentas de la Mona
                        </h5>

                        <h2 class="text-center mb-3">
                            Iniciar sesión
                        </h2>

                        <p class="text-muted text-center mb-4">
                            Acceso exclusivo para trabajadores y administradores.
                            Ingresa tu correo electrónico y contraseña para
                            acceder al sistema interno.
                        </p>

                        @if($errors->any())
                            <div class="alert alert-danger" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.procesar') }}">

                            @csrf

                            <div class="mb-3">

                                <label for="correo" class="form-label">
                                    Correo electrónico
                                </label>

                                <input
                                    type="email"
                                    class="form-control"
                                    id="correo"
                                    name="correo"
                                    value="{{ old('correo') }}"
                                    autocomplete="username"
                                    maxlength="150"
                                    required
                                >

                            </div>

                            <div class="mb-3">

                                <label for="contrasenna" class="form-label">
                                    Contraseña
                                </label>

                                <input
                                    type="password"
                                    class="form-control"
                                    id="contrasenna"
                                    name="contrasenna"
                                    autocomplete="current-password"
                                    required
                                >

                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Ingresar
                            </button>

                        </form>

                        <div class="text-center mt-3">
                            <a
                                href="{{ route('inicio') }}"
                                class="text-decoration-none"
                            >
                                Volver al inicio
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
