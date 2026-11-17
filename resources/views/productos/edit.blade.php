@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')

    <h1 class="mb-4">
        Editar producto
    </h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">

                @foreach ($errors->all() as $error)
                    <li>
                        {{ $error }}
                    </li>
                @endforeach

            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form
                method="POST"
                action="{{ route('productos.update', $producto->id_producto) }}"
                enctype="multipart/form-data"
            >

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nombre" class="form-label">
                        Nombre
                    </label>

                    <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre', $producto->nombre) }}" required>
                </div>

                <div class="mb-3">
                    <label for="id_categoria" class="form-label">
                        Categoría
                    </label>

                    <select class="form-select" id="id_categoria" name="id_categoria" required>

                        @foreach ($categorias as $categoria)

                            <option value="{{ $categoria->id_categoria }}" {{ old('id_categoria', $producto->id_categoria) == $categoria->id_categoria ? 'selected' : '' }}>
                                {{ $categoria->nombre }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">
                        Descripción
                    </label>

                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3">{{ old('descripcion', $producto->descripcion) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="precio" class="form-label">
                        Precio
                    </label>

                    <input type="number" class="form-control" id="precio" name="precio" min="0" value="{{ old('precio', $producto->precio) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock actual</label>

                    <input
                        type="number"
                        class="form-control"
                        value="{{ $producto->stock }}"
                        readonly
                    >

                    <div class="form-text">
                        Las existencias se modifican desde el módulo de movimientos de stock.
                    </div>

                    <a
                        href="{{ route('stock.index') }}"
                        class="btn btn-outline-primary mt-2"
                    >
                        Ir a movimientos de stock
                    </a>
                </div>

                <input type="hidden" name="activo" value="0"
                >

                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" {{ old('activo', $producto->activo) ? 'checked' : '' }}>

                    <label for="activo" class="form-check-label">
                        Producto activo
                    </label>
                </div>

                <button type="submit" class="btn btn-success">
                    Guardar cambios
                </button>

                <div class="mb-3">
                    <label for="imagen" class="form-label">
                        Imagen del producto
                    </label>

                    <input
                        type="file"
                        id="imagen"
                        name="imagen"
                        class="form-control @error('imagen') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    @error('imagen')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="form-text">
                        Formatos permitidos: JPG, PNG y Webp. Maximo 5 MB.
                    </div>
                </div>

                <a href="{{ route('productos.show', $producto->id_producto) }}" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>
    </div>

@endsection
