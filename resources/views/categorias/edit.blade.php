
@extends('layouts.app')

@section('contenido')

<h2 class="mb-4">Editar categoría</h2>

<div class="card">
    <div class="card-body">
        <form action="{{ route('categorias.update', $categoria) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nombre" class="form-label">
                    Nombre de la categoría
                </label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    class="form-control @error('nombre') is-invalid @enderror"
                    value="{{ old('nombre', $categoria->nombre) }}"
                    maxlength="100"
                    required
                >

                @error('nombre')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Guardar cambios
            </button>

            <a href="{{ route('categorias.index') }}" class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>
</div>

@endsection
