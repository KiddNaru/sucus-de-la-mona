@extends('layouts.publico')

@section('titulo', 'Pedido confirmado')

@section('contenido')

<div class="text-center mb-4">
    <h1 class="text-success">¡Pedido registrado!</h1>

    <p class="text-muted">
        Tu reserva fue registrada correctamente.
    </p>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body text-center">

        <h5>Código de tu pedido</h5>

        <h2 class="fw-bold text-success">
            {{ $pedido->codigo_pedido }}
        </h2>

        <p class="text-muted">
            Guarda este código para consultar el estado de tu pedido.
        </p>

        <hr>

        <p>
            <strong>Cliente:</strong>
            {{ $pedido->cliente->nombre }}
        </p>

        <p>
            <strong>Estado:</strong>
            {{ \App\Models\Pedido::etiquetaEstado($pedido->estadoActual()) }}
        </p>

        <p>
            <strong>Vencimiento de la reserva:</strong>
            {{ $pedido->fecha_vencimiento->timezone('America/Santiago')->format('d/m/Y H:i') }}
        </p>

    </div>
</div>

<div class="card mb-4">
    <div class="card-header">
        Productos reservados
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

        <div class="text-end">
            <h4>
                Total: ${{ number_format($pedido->total, 0, ',', '.') }}
            </h4>
        </div>

    </div>
</div>

<div class="text-center">
    <a href="{{ route('catalogo.index') }}" class="btn btn-success">
        Volver al catálogo
    </a>

    <a
        href="{{ route('pedido.consultar', ['codigo' => $pedido->codigo_pedido]) }}"
        class="btn btn-outline-success"
    >
        Consultar mi pedido
    </a>    
</div>

@endsection
