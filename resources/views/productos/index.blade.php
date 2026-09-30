@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
    <h1 class="mb-4">Productos</h1>

    <div class="mb-3">
        <a href="{{ route('productos.create') }}" class="btn btn-primary">
            Nuevo producto
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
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
                            <td>
                                {{ $producto->stock }}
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
                            <td colspan="6" class="text-center">
                                No hay productos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
