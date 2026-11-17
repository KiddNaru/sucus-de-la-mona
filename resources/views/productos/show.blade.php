@extends('layouts.app')

@section('titulo', 'Detalle del producto')

@section('contenido')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>
            Detalle del producto
        </h1>

        <a href="{{ route('productos.edit', $producto->id_producto) }}" class="btn btn-warning">Editar</a>

        <form action="{{ route('productos.destroy', $producto->id_producto) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Está seguro de desactivar este producto?');">
            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger"> Desactivar</button>

        </form>

        <a href="{{ route('productos.index') }}" class="btn btn-secondary">
            Volver
        </a>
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

            <div class="mb-3">
                <strong>Stock:</strong>
                {{ $producto->stock }}
            </div>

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
