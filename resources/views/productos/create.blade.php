@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')

    <h1 class="mb-4">
        Nuevo producto
    </h1>

    <div class="card">
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('productos.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="nombre" class="form-label"> Nombre </label>

                    <input type="text" class="form-control" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
                </div>

                <div class="mb-3">
                    <label for="id_categoria" class="form-label"> Categoría </label>

                    <select class="form-select" id="id_categoria" name="id_categoria" required>

                        <option value="">
                            Seleccione una categoría
                        </option>

                        @foreach ($categorias as $categoria)

                            <option value="{{ $categoria->id_categoria }}">
                                {{ $categoria->nombre }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">
                        Descripción
                    </label>

                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3">{{ old('descripcion') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="precio" class="form-label"> Precio </label>

                    <input type="number" class="form-control" id="precio" name="precio" min="0" value="{{ old('precio') }}" required>
                </div>

                <div class="mb-3">
                    <label for="stock" class="form-label"> Stock </label>

                    <input type="number" class="form-control" id="stock" name="stock" min="0" value="{{ old('stock', 0) }}" required>
                </div>

                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="activo" name="activo" value="1" checked>

                    <label for="activo" class="form-check-label"> Producto activo </label>
                </div>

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
                        Formatos permitidos: JPG, PNG y WebP. Maximo 5 MB.
                    </div>
                </div>

                <button type="submit" class="btn btn-success"> Guardar producto </button>

                <a href="{{ route('productos.index') }}" class="btn btn-secondary">Cancelar</a>

            </form>

        </div>
    </div>
@endsection
