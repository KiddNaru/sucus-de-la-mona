@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')

    <h1 class="mb-4">
        Panel de Control
    </h1>


    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title">
                        Pedidos pendientes
                    </h5>

                    <h2>
                        5
                    </h2>

                    <p class="text-muted mb-0">
                        Pedidos actualmente pendientes.
                    </p>

                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title">
                        Productos registrados
                    </h5>

                    <h2>
                        24
                    </h2>

                    <p class="text-muted mb-0">
                        Productos registrados en el catálogo.
                    </p>

                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">

                    <h5 class="card-title">
                        Productos con bajo stock
                    </h5>

                    <h2>
                        3
                    </h2>

                    <p class="text-muted mb-0">
                        Productos que requieren reposición.
                    </p>

                </div>
            </div>
        </div>

    </div>

    <div class="card mt-3">

        <div class="card-header">
            Últimos pedidos
        </div>

        <div class="card-body">

            <table class="table mb-0">

                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Cliente</th>
                        <th>Estado</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>PED-0001</td>
                        <td>Camila González</td>
                        <td>
                            <span class="badge bg-warning text-dark">
                                Pendiente
                            </span>
                        </td>
                        <td>$15.990</td>
                    </tr>

                    <tr>
                        <td>PED-0002</td>
                        <td>Diego Morales</td>
                        <td>
                            <span class="badge bg-success">
                                Listo para retiro
                            </span>
                        </td>
                        <td>$24.500</td>
                    </tr>

                </tbody>

            </table>

        </div>
    </div>

@endsection
