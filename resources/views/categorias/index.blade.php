@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1>Categorías</h1>

        <button
            type="button"
            class="btn btn-primary"
        >
            Nueva categoría
        </button>

    </div>

    <div class="card">

        <div class="card-body">

            <table class="table table-striped align-middle">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>1</td>

                        <td>
                            Suculentas
                        </td>

                        <td>
                            <span class="badge bg-success">
                                Activa
                            </span>
                        </td>

                        <td>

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
                            Maceteros
                        </td>

                        <td>
                            <span class="badge bg-success">
                                Activa
                            </span>
                        </td>

                        <td>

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
                            Insumos
                        </td>

                        <td>
                            <span class="badge bg-success">
                                Activa
                            </span>
                        </td>

                        <td>

                            <button type="button" class="btn btn-warning btn-sm">
                                Editar
                            </button>

                            <button type="button" class="btn btn-danger btn-sm">
                                Desactivar
                            </button>

                        </td>
                    </tr>

                    <tr>
                        <td>4</td>

                        <td>
                            Accesorios de Jardinería
                        </td>

                        <td>
                            <span class="badge bg-success">
                                Activa
                            </span>
                        </td>

                        <td>

                            <button type="button" class="btn btn-warning btn-sm">
                                Editar
                            </button>

                            <button type="button" class="btn btn-danger btn-sm">
                                Desactivar
                            </button>

                        </td>
                    </tr>

                    <tr>
                        <td>5</td>

                        <td>
                            Categoría de ejemplo
                        </td>

                        <td>
                            <span class="badge bg-secondary">
                                Inactiva
                            </span>
                        </td>

                        <td>

                            <button type="button" class="btn btn-warning btn-sm">
                                Editar
                            </button>

                            <button type="button" class="btn btn-secondary btn-sm" disabled>
                                Desactivada
                            </button>

                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

@endsection
