@extends('layouts.publico')

@section('titulo', $producto->nombre)

@section('contenido')

<a href="{{ route('catalogo.index') }}" class="btn btn-outline-secondary mb-4">
    Volver al catálogo
</a>

@php
    $disponibles = max(
        0,
        (int) $producto->stock - (int) ($producto->stock_reservado ?? 0)
    );
@endphp

<div class="card shadow-sm">
    <div class="row g-0">

        <div class="col-md-6">

            @if($producto->imagen)
                <img
                    src="{{ asset('storage/' . $producto->imagen) }}"
                    alt="{{ $producto->nombre }}"
                    class="img-fluid w-100 rounded-start"
                    style="max-height: 450px; object-fit: cover;"
                >
            @else
                <div class="producto-sin-imagen h-100">
                    Sin imagen
                </div>
            @endif

        </div>

        <div class="col-md-6">
            <div class="card-body p-4">

                <h2>{{ $producto->nombre }}</h2>

                <p class="text-muted">
                    Categoría: {{ $producto->categoria->nombre }}
                </p>

                <h3 class="text-success mb-4">
                    ${{ number_format($producto->precio, 0, ',', '.') }}
                </h3>

                <h5>Descripción</h5>

                <p>
                    {{ $producto->descripcion ?: 'Sin descripción disponible.' }}
                </p>

                <hr>

                @if($disponibles > 0)
                    <p class="text-success fw-bold">
                        {{ $disponibles }} unidades disponibles
                    </p>

                    <form action="{{ route('carrito.agregar') }}" method="POST" class="mt-3">
                        @csrf

                        <input
                            type="hidden"
                            name="id_producto"
                            value="{{ $producto->id_producto }}"
                        >

                        <div class="mb-3">
                            <label class="form-label">Cantidad</label>

                            <input
                                type="number"
                                name="cantidad"
                                class="form-control"
                                value="1"
                                min="1"
                                max="{{ $disponibles }}"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-success">
                            Agregar a mi pedido
                        </button>
                    </form>
                @else
                    <p class="text-danger fw-bold">
                        Producto sin disponibilidad
                    </p>
                @endif

                <p class="text-muted small">
                    La opción para agregar productos al pedido
                    estará disponible en la siguiente etapa.
                </p>

            </div>
        </div>

    </div>
</div>

@endsection
