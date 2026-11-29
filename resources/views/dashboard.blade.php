@extends('layouts.app')

@section('contenido')

<div class="mb-4">

    <h2>Panel de control</h2>

    <p class="text-muted">
        Bienvenido, {{ auth()->user()->nombre }}.
        Consulta el estado actual del negocio.
    </p>

</div>

{{-- INDICADORES PRINCIPALES --}}

<div class="row g-3 mb-4">

    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">

                <p class="text-muted mb-2">Total vendido hoy</p>

                <h3 class="text-success mb-0">
                    ${{ number_format($totalVentasHoy, 0, ',', '.') }}
                </h3>

            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">

                <p class="text-muted mb-2">Ventas de hoy</p>

                <h3 class="mb-0">
                    {{ $cantidadVentasHoy }}
                </h3>

            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">

                <p class="text-muted mb-2">Pedidos pendientes</p>

                <h3 class="text-warning mb-0">
                    {{ $pedidosPendientes }}
                </h3>

            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">

                <p class="text-muted mb-2">Pedidos confirmados</p>

                <h3 class="text-primary mb-0">
                    {{ $pedidosConfirmados }}
                </h3>

            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">

                <p class="text-muted mb-2">Productos activos</p>

                <h3 class="mb-0">
                    {{ $productosActivos }}
                </h3>

            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">

                <p class="text-muted mb-2">Productos con bajo stock</p>

                <h3 class="text-danger mb-0">
                    {{ $productosBajoStock }}
                </h3>

                <small class="text-muted">
                    5 unidades disponibles o menos
                </small>

            </div>
        </div>
    </div>

</div>

{{-- ACCESOS RAPIDOS --}}

<div class="card mb-4">

    <div class="card-header">
        <strong>Accesos rápidos</strong>
    </div>

    <div class="card-body">

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('pedidos.index') }}" class="btn btn-primary">
                Gestionar pedidos
            </a>

            <a href="{{ route('ventas.create') }}" class="btn btn-success">
                Registrar venta
            </a>

            <a href="{{ route('productos.index') }}" class="btn btn-outline-primary">
                Consultar productos
            </a>

            @if(auth()->user()?->rol?->nombre === 'Administrador')

                <a href="{{ route('stock.index') }}" class="btn btn-outline-secondary">
                    Gestionar inventario
                </a>

                <a href="{{ route('reportes.index') }}" class="btn btn-outline-secondary">
                    Ver reportes
                </a>

            @endif

            <a href="{{ route('catalogo.index') }}" class="btn btn-outline-success">
                Ver catálogo público
            </a>

        </div>

    </div>

</div>

{{-- ULTIMOS PEDIDOS --}}

<div class="card mb-4">

    <div class="card-header d-flex justify-content-between align-items-center">

        <strong>Últimos pedidos</strong>

        <a href="{{ route('pedidos.index') }}" class="btn btn-sm btn-outline-primary">
            Ver todos
        </a>

    </div>

    <div class="card-body table-responsive">

        <table class="table table-striped align-middle">

            <thead>
                <tr>
                    <th>Código</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($ultimosPedidos as $pedido)

                    @php
                        $estado = $pedido->estadoActual();

                        $color = match($estado) {
                            'pendiente' => 'warning',
                            'confirmado' => 'primary',
                            'completado' => 'success',
                            'cancelado' => 'danger',
                            default => 'secondary'
                        };
                    @endphp

                    <tr>

                        <td>{{ $pedido->codigo_pedido }}</td>

                        <td>{{ $pedido->cliente->nombre }}</td>

                        <td>
                            {{ $pedido->fecha_creacion->timezone('America/Santiago')->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            <span class="badge bg-{{ $color }}">
                                {{ ucfirst($estado) }}
                            </span>
                        </td>

                        <td>
                            ${{ number_format($pedido->total, 0, ',', '.') }}
                        </td>

                        <td>
                            <a
                                href="{{ route('pedidos.show', $pedido) }}"
                                class="btn btn-sm btn-outline-primary"
                            >
                                Ver detalle
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            No hay pedidos registrados.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- ULTIMAS VENTAS --}}

<div class="card mb-4">

    <div class="card-header d-flex justify-content-between align-items-center">

        <strong>Últimas ventas</strong>

        <a href="{{ route('ventas.index') }}" class="btn btn-sm btn-outline-primary">
            Ver todas
        </a>

    </div>

    <div class="card-body table-responsive">

        <table class="table table-striped align-middle">

            <thead>
                <tr>
                    <th>ID venta</th>
                    <th>Fecha</th>
                    <th>Tipo</th>
                    <th>Responsable</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($ultimasVentas as $venta)

                    <tr>

                        <td>{{ $venta->id_venta }}</td>

                        <td>
                            {{ $venta->fecha_venta->timezone('America/Santiago')->format('d/m/Y H:i') }}
                        </td>

                        <td>

                            @if($venta->id_pedido)
                                <span class="badge bg-primary">
                                    Pedido
                                </span>
                            @else
                                <span class="badge bg-success">
                                    Presencial
                                </span>
                            @endif

                        </td>

                        <td>{{ $venta->usuario->nombre }}</td>

                        <td>
                            ${{ number_format($venta->total, 0, ',', '.') }}
                        </td>

                        <td>
                            <a
                                href="{{ route('ventas.show', $venta) }}"
                                class="btn btn-sm btn-outline-primary"
                            >
                                Ver detalle
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            No hay ventas registradas.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
