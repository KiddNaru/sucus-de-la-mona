@extends('layouts.publico')

@section('titulo', 'Catalogo - Suculentas de la Mona')

@section('contenido')

<div class="mb-4">
    <h1>Catálogo de productos</h1>
    <p class="text-muted">
        Explora nuestras suculentas y productos disponibles.
    </p>
</div>

<div class="card mb-4">
    <div class="card-body">

        <form action="{{ route('catalogo.index') }}" method="GET">
            <div class="row g-3 align-items-end">

                <div class="col-md-5">
                    <label class="form-label">Buscar producto</label>

                    <input
                        type="text"
                        name="nombre"
                        class="form-control"
                        placeholder="Nombre del producto"
                        value="{{ request('nombre') }}"
                    >
                </div>

                <div class="col-md-4">
                    <label class="form-label">Categoria</label>

                    <select name="id_categoria" class="form-select">
                        <option value="">Todas las categorias</option>

                        @foreach($categorias as $categoria)
                            <option
                                value="{{ $categoria->id_categoria }}"
                                @selected(request('id_categoria') == $categoria->id_categoria)
                            >
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        Buscar
                    </button>

                    <a
                        href="{{ route('catalogo.index') }}"
                        class="btn btn-outline-secondary"
                    >
                        Limpiar
                    </a>
                </div>

            </div>
        </form>

    </div>
</div>

<div class="row g-4">

    @forelse($productos as $producto)

        @php
            $disponibles = max(
                0,
                (int) $producto->stock - (int) ($producto->stock_reservado ?? 0)
            );
        @endphp

        <div class="col-md-6 col-lg-4">

            <div class="card h-100 shadow-sm">

                @if($producto->imagen)
                    <img
                        src="{{ asset('storage/' . $producto->imagen) }}"
                        alt="{{ $producto->nombre }}"
                        class="card-img-top producto-imagen"
                    >
                @else
                    <div class="producto-sin-imagen">
                        Sin imagen
                    </div>
                @endif

                <div class="card-body d-flex flex-column">

                    <h5 class="card-title">
                        {{ $producto->nombre }}
                    </h5>

                    <p class="text-muted small">
                        {{ $producto->categoria->nombre }}
                    </p>

                    <h4 class="text-success">
                        ${{ number_format($producto->precio, 0, ',', '.') }}
                    </h4>

                    @if($disponibles > 0)
                        <p class="text-success">
                            Disponibles: {{ $disponibles }}
                        </p>
                    @else
                        <p class="text-danger">
                            Sin disponibilidad
                        </p>
                    @endif

                    <a
                        href="{{ route('catalogo.show', $producto) }}"
                        class="btn btn-outline-success mt-auto"
                    >
                        Ver producto
                    </a>

                    @if($disponibles > 0)
                        <form action="{{ route('carrito.agregar') }}" method="POST" class="mt-2">
                            @csrf

                            <input
                                type="hidden"
                                name="id_producto"
                                value="{{ $producto->id_producto }}"
                            >

                            <input type="hidden" name="cantidad" value="1">

                            <button type="submit" class="btn btn-success w-100">
                                Agregar al pedido
                            </button>
                        </form>
                    @endif

                </div>
            </div>

        </div>

    @empty

        <div class="col-12">
            <div class="alert alert-info">
                No se encontraron productos.
            </div>
        </div>

    @endforelse

</div>

<div class="mt-4">
    {{ $productos->links('pagination::bootstrap-5') }}
</div>

@endsection
