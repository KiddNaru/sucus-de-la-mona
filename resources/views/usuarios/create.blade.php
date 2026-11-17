
@extends('layouts.app')

@section('contenido')

<h2 class="mb-4">Nuevo usuario</h2>

<div class="card">
    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nombre</label>

                <input
                    type="text"
                    name="nombre"
                    class="form-control"
                    value="{{ old('nombre') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>

                <input
                    type="email"
                    name="correo"
                    class="form-control"
                    value="{{ old('correo') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Rol</label>

                <select name="id_rol" class="form-select" required>
                    <option value="">Seleccione un rol</option>

                    @foreach($roles as $rol)
                        <option
                            value="{{ $rol->id_rol }}"
                            @selected(old('id_rol') == $rol->id_rol)
                        >
                            {{ $rol->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Contraseña</label>

                <input
                    type="password"
                    name="contrasenna"
                    class="form-control"
                    minlength="8"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Confirmar contraseña</label>

                <input
                    type="password"
                    name="contrasenna_confirmation"
                    class="form-control"
                    minlength="8"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary">
                Guardar usuario
            </button>

            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                Cancelar
            </a>
        </form>
    </div>
</div>

@endsection
