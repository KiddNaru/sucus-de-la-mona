@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>Detalle de venta #{{ $venta->id_venta }}</h2>

    <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary">
        Volver
    </a>

</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card mb-4">

    <div class="card-header">
        Información de la venta
    </div>

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-6">
                <strong>Fecha de venta:</strong>

                <p>
                    {{ $venta->fecha_venta->timezone('America/Santiago')->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="col-md-6">
                <strong>Responsable:</strong>
                <p>{{ $venta->usuario->nombre }}</p>
            </div>

            <div class="col-md-6">
                <strong>Tipo de venta:</strong>

                <p>
                    {{ $venta->id_pedido ? 'Desde pedido' : 'Presencial' }}
                </p>
            </div>

            <div class="col-md-6">
                <strong>Pedido asociado:</strong>

                @if($venta->pedido)

                    <p>
                        <a href="{{ route('pedidos.show', $venta->pedido) }}">
                            {{ $venta->pedido->codigo_pedido }}
                        </a>
                    </p>

                @else

                    <p>No aplica</p>

                @endif
            </div>

        </div>

    </div>

</div>

<div class="card">

    <div class="card-header">
        Productos vendidos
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

                @foreach($venta->detalles as $detalle)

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

        <div class="text-end mt-4">

            <h3 class="text-success">
                Total: ${{ number_format($venta->total, 0, ',', '.') }}
            </h3>

        </div>

    </div>

</div>

@endsection
