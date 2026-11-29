
@extends('layouts.app')

@section('contenido')

<div class="mb-4">
    <h2>Reportes</h2>

    <p class="text-muted">
        Consulta información sobre ventas, pedidos e inventario.
    </p>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

{{-- FILTROS GENERALES --}}

<div class="card mb-4">

    <div class="card-header">
        Filtros de reportes
    </div>

    <div class="card-body">

        <form action="{{ route('reportes.index') }}" method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-md-3">

                    <label for="desde" class="form-label">
                        Fecha inicial
                    </label>

                    <input
                        type="date"
                        id="desde"
                        name="desde"
                        class="form-control"
                        value="{{ $desde }}"
                    >

                </div>

                <div class="col-md-3">

                    <label for="hasta" class="form-label">
                        Fecha final
                    </label>

                    <input
                        type="date"
                        id="hasta"
                        name="hasta"
                        class="form-control"
                        value="{{ $hasta }}"
                    >

                </div>


                <div class="col-md-3 d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        Generar reportes
                    </button>

                    <a
                        href="{{ route('reportes.index') }}"
                        class="btn btn-outline-secondary"
                    >
                        Limpiar
                    </a>

                </div>

            </div>

        </form>

    </div>

</div>

{{-- INDICADORES GENERALES --}}

<div class="row g-3 mb-4">

    <div class="col-md-4">

        <div class="card h-100 shadow-sm">

            <div class="card-body">

                <p class="text-muted mb-2">
                    Total de ventas
                </p>

                <h3 class="text-success mb-0">
                    ${{ number_format($totalVentas, 0, ',', '.') }}
                </h3>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card h-100 shadow-sm">

            <div class="card-body">

                <p class="text-muted mb-2">
                    Ventas registradas
                </p>

                <h3 class="mb-0">
                    {{ $cantidadVentas }}
                </h3>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card h-100 shadow-sm">

            <div class="card-body">

                <p class="text-muted mb-2">
                    Venta promedio por pedido
                </p>

                <h3 class="mb-0">
                    ${{ number_format($ticketPromedio, 0, ',', '.') }}
                </h3>

            </div>

        </div>

    </div>

</div>

{{-- REPORTE 1 --}}

<div class="card mb-4">

    <div class="card-header">
        <strong>1. Ventas por período</strong>
    </div>

    <div class="card-body table-responsive">

        <table class="table table-striped align-middle">

            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Cantidad de ventas</th>
                    <th>Total vendido</th>
                </tr>
            </thead>

            <tbody>

                @forelse($ventasPorDia as $fecha => $datos)

                    <tr>

                        <td>
                            {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}
                        </td>

                        <td>{{ $datos['cantidad'] }}</td>

                        <td>
                            ${{ number_format($datos['total'], 0, ',', '.') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            No existen ventas durante este período.
                        </td>
                    </tr>

                @endforelse

            </tbody>

            <tfoot>

                <tr class="fw-bold">

                    <td>Total</td>

                    <td>{{ $cantidadVentas }}</td>

                    <td>
                        ${{ number_format($totalVentas, 0, ',', '.') }}
                    </td>

                </tr>

            </tfoot>

        </table>

    </div>

</div>

{{-- REPORTE 2 --}}

<div class="card mb-4">

    <div class="card-header">
        <strong>2. Productos más vendidos</strong>
    </div>

    <div class="card-body table-responsive">

        <p class="text-muted">
            Los 10 productos con más unidades vendidas durante el período.
        </p>

        <table class="table table-striped align-middle">

            <thead>
                <tr>
                    <th>Posición</th>
                    <th>Producto</th>
                    <th>Unidades vendidas</th>
                    <th>Total vendido</th>
                </tr>
            </thead>

            <tbody>

                @forelse($productosVendidos as $producto)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $producto->nombre }}</td>

                        <td>{{ $producto->unidades }}</td>

                        <td>
                            ${{ number_format($producto->ingresos, 0, ',', '.') }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            No existen productos vendidos durante este período.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

{{-- REPORTE 3 --}}

<div class="card mb-4">

    <div class="card-header">
        <strong>3. Pedidos por estado</strong>
    </div>

    <div class="card-body">

        <p class="text-muted">
            Estado actual de los pedidos creados durante el período.
        </p>

        @foreach($estados as $estado)

            @php
                $cantidad = $pedidosPorEstado->get($estado, 0);

                $porcentaje = $totalPedidos > 0
                    ? round(($cantidad / $totalPedidos) * 100, 1)
                    : 0;

                $color = match($estado) {
                    'pendiente' => 'warning',
                    'confirmado' => 'primary',
                    'completado' => 'success',
                    'cancelado' => 'danger',
                    default => 'secondary'
                };
            @endphp

            <div class="mb-3">

                <div class="d-flex justify-content-between mb-1">

                    <strong>{{ ucfirst($estado) }}</strong>

                    <span>
                        {{ $cantidad }} pedidos ({{ $porcentaje }}%)
                    </span>

                </div>

                <div
                    class="progress"
                    role="progressbar"
                    aria-label="{{ ucfirst($estado) }}"
                    aria-valuenow="{{ $porcentaje }}"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >

                    <div
                        class="progress-bar bg-{{ $color }}"
                        style="width: {{ $porcentaje }}%"
                    ></div>

                </div>

            </div>

        @endforeach

        <hr>

        <strong>Total de pedidos: {{ $totalPedidos }}</strong>

    </div>

</div>

{{-- REPORTE 4 --}}

<div class="card mb-4">

    <div class="card-header">
        <strong>4. Productos con bajo stock</strong>
    </div>

    <div class="card-body table-responsive">

        <p class="text-muted">
            Productos activos con {{ $stockMaximo }} unidades disponibles
            o menos. Se considera el inventario actual.
        </p>

        <table class="table table-striped align-middle">

            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Stock físico</th>
                    <th>Reservado</th>
                    <th>Disponible</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>

                @forelse($productosBajoStock as $item)

                    <tr>

                        <td>{{ $item['producto']->nombre }}</td>

                        <td>
                            {{ $item['producto']->categoria?->nombre }}
                        </td>

                        <td>{{ $item['producto']->stock }}</td>

                        <td>{{ $item['reservado'] }}</td>

                        <td>{{ $item['disponible'] }}</td>

                        <td>

                            @if($item['disponible'] === 0)

                                <span class="badge bg-danger">
                                    Sin disponibilidad
                                </span>

                            @else

                                <span class="badge bg-warning text-dark">
                                    Stock bajo
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            No existen productos con bajo stock.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <a
            href="{{ route('stock.index') }}"
            class="btn btn-outline-primary"
        >
            Gestionar inventario
        </a>

    </div>

</div>

@endsection
