
@extends('layouts.app')

@section('contenido')

<h2 class="mb-4">Editar usuario</h2>

<div class="card">
    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nombre</label>

                <input
                    type="text"
                    name="nombre"
                    class="form-control"
                    value="{{ old('nombre', $usuario->nombre) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>

                <input
                    type="email"
                    name="correo"
                    class="form-control"
                    value="{{ old('correo', $usuario->correo) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Rol</label>

                <select name="id_rol" class="form-select" required>
                    @foreach($roles as $rol)
                        <option
                            value="{{ $rol->id_rol }}"
                            @selected(old('id_rol', $usuario->id_rol) == $rol->id_rol)
                        >
                            {{ $rol->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Nueva contraseña (opcional)</label>

                <input
                    type="password"
                    name="contrasenna"
                    class="form-control"
                    minlength="8"
                >

                <div class="form-text">
                    Deja este campo vacío para conservar la contraseña actual.
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirmar nueva contraseña</label>

                <input
                    type="password"
                    name="contrasenna_confirmation"
                    class="form-control"
                    minlength="8"
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Guardar cambios
            </button>

            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>
</div>

@endsection
