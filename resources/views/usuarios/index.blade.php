@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Usuarios</h1>

        <button type="button" class="btn btn-primary">
            Nuevo usuario
        </button>

    </div>

    <div class="card">

        <div class="card-body">

            <table class="table table-striped align-middle">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>1</td>

                        <td>
                            Administrador Principal
                        </td>

                        <td>
                            admin@sistema.cl
                        </td>

                        <td>
                            <span class="badge bg-primary">
                                Administrador
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-success">
                                Activo
                            </span>
                        </td>

                        <td>

                            <button type="button" class="btn btn-info btn-sm">
                                Ver
                            </button>

                            <button type="button" class="btn btn-warning btn-sm">
                                Editar
                            </button>

                            <button type="button" class="btn btn-danger btn-sm">
                                Desactivar
                            </button>

                        </td>
                    </tr>

                    <tr>
                        <td>2</td>

                        <td>
                            Trabajador Ejemplo
                        </td>

                        <td>
                            trabajador@sistema.cl
                        </td>

                        <td>
                            <span class="badge bg-secondary">
                                Trabajador
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-success">
                                Activo
                            </span>
                        </td>

                        <td>

                            <button type="button" class="btn btn-info btn-sm">
                                Ver
                            </button>

                            <button type="button" class="btn btn-warning btn-sm">
                                Editar
                            </button>

                            <button type="button" class="btn btn-danger btn-sm">
                                Desactivar
                            </button>

                        </td>
                    </tr>

                    <tr>
                        <td>3</td>

                        <td>
                            Usuario Desactivado
                        </td>

                        <td>
                            inactivo@sistema.cl
                        </td>

                        <td>
                            <span class="badge bg-secondary">
                                Trabajador
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-dark">
                                Inactivo
                            </span>
                        </td>

                        <td>

                            <button type="button" class="btn btn-info btn-sm">
                                Ver
                            </button>

                            <button type="button" class="btn btn-warning btn-sm">
                                Editar
                            </button>

                            <button type="button" class="btn btn-secondary btn-sm" disabled>
                                Desactivado
                            </button>

                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

@endsection
