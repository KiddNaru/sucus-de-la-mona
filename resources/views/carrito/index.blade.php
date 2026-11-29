@extends('layouts.publico')

@section('titulo', 'Mi pedido')

@section('contenido')

<h1 class="mb-4">Mi pedido</h1>

@if(count($items) === 0)

    <div class="alert alert-info">
        Tu pedido todavía no tiene productos.
    </div>

    <a href="{{ route('catalogo.index') }}" class="btn btn-success">
        Ver catálogo
    </a>

@else

    <div class="card">
        <div class="card-body table-responsive">

            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($items as $item)

                        @php
                            $producto = $item['producto'];
                        @endphp

                        <tr>
                            <td>
                                <strong>{{ $producto->nombre }}</strong>

                                <div class="text-muted small">
                                    Disponibles: {{ $item['disponibles'] }}
                                </div>

                                @if($item['cantidad'] > $item['disponibles'])
                                    <div class="text-danger small">
                                        Debes reducir la cantidad.
                                    </div>
                                @endif
                            </td>

                            <td>
                                ${{ number_format($producto->precio, 0, ',', '.') }}
                            </td>

                            <td>
                                <form
                                    action="{{ route('carrito.actualizar', $producto->id_producto) }}"
                                    method="POST"
                                    class="d-flex gap-2"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="number"
                                        name="cantidad"
                                        class="form-control"
                                        style="width: 90px;"
                                        min="1"
                                        max="{{ $item['disponibles'] }}"
                                        value="{{ $item['cantidad'] }}"
                                        required
                                    >

                                    <button type="submit" class="btn btn-outline-primary btn-sm">
                                        Actualizar
                                    </button>
                                </form>
                            </td>

                            <td>
                                ${{ number_format($item['subtotal'], 0, ',', '.') }}
                            </td>

                            <td>
                                <form
                                    action="{{ route('carrito.eliminar', $producto->id_producto) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @endforeach
                </tbody>
            </table>

            <div class="text-end mt-4">
                <h3>
                    Total: ${{ number_format($total, 0, ',', '.') }}
                </h3>

                <p class="text-muted">
                    El stock se reservará al confirmar el pedido.
                </p>

                <a href="{{ route('catalogo.index') }}" class="btn btn-outline-secondary">
                    Seguir comprando
                </a>
            </div>

        </div>
    </div>


    <div class="card mt-4">
        <div class="card-header">
            <h5 class="mb-0">Confirmar pedido</h5>
        </div>

        <div class="card-body">

            <p class="text-muted">
                Ingresa tus datos para reservar los productos durante 7 días.
            </p>

            <form action="{{ route('pedido.confirmar') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nombre completo</label>

                        <input
                            type="text"
                            name="nombre"
                            class="form-control"
                            value="{{ old('nombre') }}"
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Teléfono</label>

                        <input
                            type="tel"
                            name="telefono"
                            class="form-control"
                            value="{{ old('telefono') }}"
                            maxlength="20"
                            required
                        >
                    </div>

                    
                    <div class="col-md-12">

                        <label for="correo" class="form-label">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            id="correo"
                            name="correo"
                            class="form-control"
                            value="{{ old('correo') }}"
                            maxlength="150"
                            required
                        >

                    </div>


                    <div class="col-12">
                        <div class="alert alert-info">
                            Tu reserva tendrá una duración de 7 días.
                            Conserva el código que recibirás al confirmar.
                        </div>
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-success">
                            Confirmar pedido
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>


@endif

@endsection
