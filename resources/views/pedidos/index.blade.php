@extends('layouts.app')

@section('titulo', 'Pedidos')

@section('contenido')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Pedidos</h1>
    </div>

    <div class="card">
        <div class="card-body">

            <div class="mb-3">
                <button type="button" class="btn btn-outline-secondary">
                    Todos
                </button>

                <button type="button" class="btn btn-outline-warning">
                    Pendientes
                </button>

                <button type="button" class="btn btn-outline-success">
                    Finalizados
                </button>
            </div>

            <table class="table table-striped align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>1</td>
                        <td>PED-0001</td>
                        <td>Camila González</td>
                        <td>28-09-2026</td>
                        <td>$15.990</td>
                        <td>
                            <span class="badge bg-warning text-dark">
                                Pendiente
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-info btn-sm">
                                Ver
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>PED-0002</td>
                        <td>Diego Morales</td>
                        <td>27-09-2026</td>
                        <td>$24.500</td>
                        <td>
                            <span class="badge bg-success">
                                Listo para retiro
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-info btn-sm">
                                Ver
                            </button>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>
    </div>

@endsection
