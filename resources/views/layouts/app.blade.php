<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'Sistema Suculentas')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

    <div class="container-fluid">
        <div class="row min-vh-100">
            <aside class="col-md-3 col-lg-2 bg-dark text-white p-3">

                <h4 class="mb-4">Sistema Suculentas</h4>
                <p class="small text-white-50">{{ Auth::user()->nombre }}</p>

                <hr>

                <nav class="nav flex-column">

                    <a href="{{ route('dashboard') }}" class="nav-link text-white">
                        Dashboard
                    </a>

                    <a href="{{ route('pedidos.index') }}" class="nav-link text-white">
                        Pedidos
                    </a>

                    <a href="{{ route('ventas.index') }}" class="nav-link text-white">
                        Ventas
                    </a>


                    <a href="{{ route('productos.index') }}" class="nav-link text-white">
                        Productos
                    </a>

                    @if(auth()->user()->rol?->nombre === 'Administrador')

                        <a href="{{ route('categorias.index') }}" class="nav-link text-white">
                            Categorías
                        </a>

                        <a href="{{ route('reportes.index') }}" class="nav-link text-white">
                            Reportes
                        </a>

                        <a href="{{ route('stock.index') }}" class="nav-link text-white">
                            Movimientos de stock
                        </a>

                        <a href="{{ route('usuarios.index') }}" class="nav-link text-white">
                            Usuarios
                        </a>

                    @endif
                </nav>
                <hr>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"class="btn btn-outline-light w-100">
                        Cerrar sesión
                    </button>
                </form>

            </aside>

            <main class="col-md-9 col-lg-10 p-4">

                @yield('contenido')

            </main>

        </div>
    </div>

</body>
</html>
