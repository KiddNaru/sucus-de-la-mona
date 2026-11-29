
@extends('layouts.publico')

@section('titulo', 'Consultar pedido')

@section('contenido')

<h1 class="mb-3">Consultar pedido</h1>

<p class="text-muted">
    Ingresa el código que recibiste al confirmar tu pedido.
</p>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <form action="{{ route('pedido.consultar') }}" method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-md-9">
                    <label for="codigo" class="form-label">
                        Código del pedido
                    </label>

                    <input
                        type="text"
                        id="codigo"
                        name="codigo"
                        class="form-control"
                        placeholder="PED-XXXXXXXXXXXX"
                        value="{{ $codigo }}"
                        maxlength="20"
                        required
                    >
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-success w-100">
                        Consultar
                    </button>
                </div>

            </div>

        </form>

    </div>
</div>

@if($codigo !== '')

    @if($pedido)

        @php
            $estado = $pedido->estadoActual();

            $colorEstado = match($estado) {
                'pendiente' => 'warning',
                'confirmado' => 'primary',
                'completado' => 'success',
                'cancelado' => 'danger',
                'vencido' => 'secondary',
                default => 'secondary'
            };
        @endphp


        <div class="card shadow-sm mb-4">

            <div class="card-header">
                Información del pedido
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <p class="text-muted mb-1">Código</p>
                        <h5>{{ $pedido->codigo_pedido }}</h5>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted mb-1">Estado</p>

                        <span class="badge bg-{{ $colorEstado }} fs-6">
                            {{ ucfirst($estado) }}
                        </span>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted mb-1">
                            Fecha de creación
                        </p>

                        <p>
                            {{ $pedido->fecha_creacion->timezone('America/Santiago')->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted mb-1">
                            Vencimiento de la reserva
                        </p>

                        <p>
                            {{ $pedido->fecha_vencimiento->timezone('America/Santiago')->format('d/m/Y H:i') }}
                        </p>
                    </div>

                </div>

                @if($estado === 'vencido')
                    <div class="alert alert-warning mb-0">
                        El plazo de reserva de este pedido ha vencido.
                    </div>
                @endif

            </div>
        </div>

        <div class="card shadow-sm">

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
                                <td>
                                    {{ $detalle->producto?->nombre ?? 'Producto no disponible' }}
                                </td>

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

                <div class="text-end mt-4">
                    <h4>
                        Total: ${{ number_format($pedido->total, 0, ',', '.') }}
                    </h4>
                </div>

            </div>
        </div>

    @else

        <div class="alert alert-warning">
            No encontramos un pedido asociado al código ingresado.
            Comprueba que esté escrito correctamente.
        </div>

    @endif

@endif

@endsection
