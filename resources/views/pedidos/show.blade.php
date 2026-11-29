
@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Detalle del pedido</h2>

    <a href="{{ route('pedidos.index') }}" class="btn btn-outline-secondary">
        Volver
    </a>

</div>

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

<div class="row g-4 mb-4">

    <div class="col-md-6">

        <div class="card h-100">
            <div class="card-header">
                Información del pedido
            </div>

            <div class="card-body">

                <p>
                    <strong>ID interno:</strong>
                    {{ $pedido->id_pedido }}
                </p>

                <p>
                    <strong>Código:</strong>
                    {{ $pedido->codigo_pedido }}
                </p>

                <p>
                    <strong>Estado:</strong>

                    <span class="badge bg-{{ $color }}">
                        {{ ucfirst($estado) }}
                    </span>
                </p>

                <p>
                    <strong>Fecha de creación:</strong>
                    {{ $pedido->fecha_creacion->timezone('America/Santiago')->format('d/m/Y H:i') }}
                </p>

                <p>
                    <strong>Vencimiento:</strong>
                    {{ $pedido->fecha_vencimiento->timezone('America/Santiago')->format('d/m/Y H:i') }}
                </p>

                <p class="mb-0">
                    <strong>Responsable:</strong>
                    {{ $pedido->responsable?->nombre ?? 'Sin asignar' }}
                </p>

            </div>
        </div>

    </div>

    <div class="col-md-6">

        <div class="card h-100">
            <div class="card-header">
                Información del cliente
            </div>

            <div class="card-body">

                <p>
                    <strong>Nombre:</strong>
                    {{ $pedido->cliente->nombre }}
                </p>

                <p>
                    <strong>Teléfono:</strong>
                    {{ $pedido->cliente->telefono }}
                </p>

                <p>
                    <strong>Correo:</strong>
                    {{ $pedido->cliente->correo ?: 'No registrado' }}
                </p>

            </div>
        </div>

    </div>

</div>

<div class="card mb-4">

    <div class="card-header">
        Productos del pedido
    </div>

    <div class="card-body table-responsive">

        <table class="table align-middle">

            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>

                @foreach($pedido->detalles as $detalle)

                    <tr>
                        <td>{{ $detalle->producto->nombre }}</td>

                        <td>{{ $detalle->cantidad }}</td>

                        <td>
                            ${{ number_format($detalle->precio_unitario, 0, ',', '.') }}
                        </td>

                        <td>
                            ${{ number_format($detalle->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>

                @endforeach

            </tbody>

        </table>

        <div class="text-end">
            <h4>
                Total: ${{ number_format($pedido->total, 0, ',', '.') }}
            </h4>
        </div>

    </div>

</div>

<div class="card">

    <div class="card-header">
        Gestión del pedido
    </div>

    <div class="card-body">

        <div class="d-flex flex-wrap gap-2">

            @if($estado === 'pendiente')

                <form action="{{ route('pedidos.estado', $pedido) }}" method="POST">

                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="estado" value="confirmado">

                    <button type="submit" class="btn btn-primary">
                        Confirmar pedido
                    </button>

                </form>

            @endif

            @if(in_array($estado, ['pendiente', 'confirmado'], true))

                <form
                    action="{{ route('pedidos.estado', $pedido) }}"
                    method="POST"
                    onsubmit="return confirm('¿Estás seguro de cancelar este pedido?');"
                >

                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="estado" value="cancelado">

                    <button type="submit" class="btn btn-outline-danger">
                        Cancelar pedido
                    </button>

                </form>

            @else

                <p class="text-muted mb-0">
                    Este pedido ya no admite cambios de estado.
                </p>

            @endif

        </div>


        @if($estado === 'confirmado')

            <div class="alert alert-info mt-3">
                El pedido está confirmado y sus productos permanecen reservados.
            </div>

            <form
                action="{{ route('ventas.desdePedido', $pedido) }}"
                method="POST"
                onsubmit="return confirm('¿Confirmas la venta de este pedido? Se descontarán las unidades del inventario.');"
            >
                @csrf

                <button type="submit" class="btn btn-success">
                    Registrar venta
                </button>
            </form>

        @elseif($estado === 'completado' && $pedido->venta)

            <div class="alert alert-success mt-3">
                Este pedido tiene una venta registrada.
            </div>

            <a
                href="{{ route('ventas.show', $pedido->venta) }}"
                class="btn btn-outline-success"
            >
                Ver venta asociada
            </a>

        @endif


    </div>

</div>

@endsection
