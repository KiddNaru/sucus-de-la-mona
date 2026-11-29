@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
    <h1 class="mb-4">Productos</h1>


    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="mb-3">
        @if(auth()->user()->rol?->nombre === 'Administrador')

            <a href="{{ route('productos.create') }}" class="btn btn-primary">
                Nuevo producto
            </a>

        @endif
    </div>

    <div class="card mb-4">
        <div class="card-body">

            <form action="{{ route('productos.index') }}" method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-md-3">
                        <label class="form-label">Nombre</label>

                        <input
                            type="text"
                            name="nombre"
                            class="form-control"
                            placeholder="Buscar por nombre"
                            value="{{ request('nombre') }}"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Categoría</label>

                        <select name="id_categoria" class="form-select">

                            <option value="">Todas las categorías</option>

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

                    <div class="col-md-2">
                        <label class="form-label">Stock fisico minimo</label>

                        <input
                            type="number"
                            name="stock_min"
                            class="form-control"
                            min="0"
                            value="{{ request('stock_min') }}"
                        >
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Stock fisico maximo</label>

                        <input
                            type="number"
                            name="stock_max"
                            class="form-control"
                            min="0"
                            value="{{ request('stock_max') }}"
                        >
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Buscar
                        </button>

                        <a
                            href="{{ route('productos.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            Limpiar
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock físico</th>
                        <th>Reservado</th>
                        <th>Disponible</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productos as $producto)
                        <tr>
                            <td>
                                {{ $producto->id_producto }}
                            </td>
                            <td>
                                {{ $producto->nombre }}
                            </td>
                            <td>
                                {{ $producto->categoria->nombre }}
                            </td>
                            <td>
                                ${{ number_format($producto->precio, 0, ',', '.') }}
                            </td>

                            @php
                                $stockFisico = (int) $producto->stock;
                                $stockReservado = (int) ($producto->stock_reservado ?? 0);
                                $stockDisponible = max(0, $stockFisico - $stockReservado);
                            @endphp

                            <td>
                                {{ $stockFisico }}
                            </td>

                            <td>
                                <span class="text-warning fw-bold">
                                    {{ $stockReservado }}
                                </span>
                            </td>

                            <td>
                                @if($stockDisponible === 0)
                                    <span class="badge bg-danger">
                                        {{ $stockDisponible }}
                                    </span>
                                @elseif($stockDisponible <= 5)
                                    <span class="badge bg-warning text-dark">
                                        {{ $stockDisponible }}
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        {{ $stockDisponible }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if ($producto->activo)
                                    Activo
                                @else
                                    Inactivo
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('productos.show', $producto->id_producto) }}"class="btn btn-info btn-sm">
                                    Ver
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center">
                                No hay productos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
