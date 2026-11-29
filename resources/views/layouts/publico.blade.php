<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'Suculentas de la Mona')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background-color: #f8f9f6;
        }

        .navbar {
            background-color: #315c40;
        }

        .producto-imagen {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }

        .producto-sin-imagen {
            height: 230px;
            background-color: #e9eee8;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('inicio') }}">
                Suculentas de la Mona
            </a>
            <div class="d-flex gap-3 align-items-center">

                <a
                    href="{{ route('inicio') }}"
                    class="text-white text-decoration-none"
                >
                    Inicio
                </a>

                <a
                    href="{{ route('catalogo.index') }}"
                    class="text-white text-decoration-none"
                >
                    Catálogo
                </a>

                <a
                    href="{{ route('carrito.index') }}"
                    class="text-white text-decoration-none"
                >
                    Mi pedido ({{ array_sum(session('carrito', [])) }})
                </a>

                <a
                    href="{{ route('pedido.consultar') }}"
                    class="text-white text-decoration-none"
                >
                    Consultar pedido
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">
                        Panel interno
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                        Acceso interno
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-5">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="border-top py-4 text-center text-muted">
        Suculentas de la Mona
    </footer>

</body>
</html>
