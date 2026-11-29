@extends('layouts.app')

@section('titulo', 'Detalle del producto')

@section('contenido')


    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Detalle del producto</h1>

        <div class="d-flex gap-2">

            @if(auth()->user()->rol?->nombre === 'Administrador')

                <a
                    href="{{ route('productos.edit', $producto->id_producto) }}"
                    class="btn btn-warning"
                >
                    Editar
                </a>

                @if($producto->activo)

                    <form
                        action="{{ route('productos.destroy', $producto->id_producto) }}"
                        method="POST"
                        class="d-inline"
                        onsubmit="return confirm('¿Está seguro de desactivar este producto?');"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger">
                            Desactivar
                        </button>

                    </form>

                @endif

            @endif

            <a
                href="{{ route('productos.index') }}"
                class="btn btn-secondary"
            >
                Volver
            </a>

        </div>

    </div>


    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <strong>ID:</strong>
                {{ $producto->id_producto }}
            </div>

            <div class="mb-3">
                <strong>Nombre:</strong>
                {{ $producto->nombre }}
            </div>

            <div class="mb-3">
                <strong>Categoría:</strong>
                {{ $producto->categoria->nombre }}
            </div>

            <div class="mb-3">
                <strong>Descripción:</strong>

                @if ($producto->descripcion)
                    {{ $producto->descripcion }}
                @else
                    Sin descripción
                @endif
            </div>

            <div class="mb-3">
                <strong>Precio:</strong>
                ${{ number_format($producto->precio, 0, ',', '.') }}
            </div>


            @php
                $stockFisico = (int) $producto->stock;
                $stockReservado = (int) ($producto->stock_reservado ?? 0);
                $stockDisponible = max(0, $stockFisico - $stockReservado);
            @endphp

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="border rounded p-3">
                        <strong>Stock físico</strong>
                        <h3 class="mb-0 mt-2">
                            {{ $stockFisico }}
                        </h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3">
                        <strong>Stock reservado</strong>
                        <h3 class="text-warning mb-0 mt-2">
                            {{ $stockReservado }}
                        </h3>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3">
                        <strong>Stock disponible</strong>
                        <h3 class="{{ $stockDisponible === 0 ? 'text-danger' : 'text-success' }} mb-0 mt-2">
                            {{ $stockDisponible }}
                        </h3>
                    </div>
                </div>

            </div>

            @if(!$producto->activo)
                <div class="alert alert-secondary">
                    Este producto está inactivo y no admite nuevas ventas.
                </div>
            @endif


            <div class="mb-3">
                <strong>Estado:</strong>

                @if ($producto->activo)
                    <span class="badge bg-success">
                        Activo
                    </span>
                @else
                    <span class="badge bg-secondary">
                        Inactivo
                    </span>
                @endif
            </div>

            <div class="mb-3">
                <h5>Imagen del producto</h5>

                @if($producto->imagen)
                    <img
                        src="{{ asset('storage/' . $producto->imagen) }}"
                        alt="{{ $producto->nombre }}"
                        class="img-thumbnail"
                        style="max-width: 300px;"
                    >
                @else
                    <p class="text-muted">
                        Este producto no tiene imagen registrada.
                    </p>
                @endif
            </div>

        </div>
    </div>

@endsection
