@extends('layouts.app')

@section('titulo', 'Reportes')

@section('contenido')

    <h1 class="mb-4">
        Reportes
    </h1>

    <p class="text-muted mb-4">
        Consulte información resumida relacionada con las operaciones del sistema.
    </p>

    <div class="row">

        <div class="col-md-6 mb-4">

            <div class="card h-100">

                <div class="card-body">

                    <h5 class="card-title">
                        Ventas por período
                    </h5>

                    <p class="card-text">
                        Permite consultar las ventas realizadas dentro de un período determinado.
                    </p>

                    <div class="mb-3">

                        <label class="form-label">
                            Fecha inicial
                        </label>

                        <input
                            type="date"
                            class="form-control"
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Fecha final
                        </label>

                        <input
                            type="date"
                            class="form-control"
                        >

                    </div>

                    <button
                        type="button"
                        class="btn btn-primary"
                    >
                        Generar reporte
                    </button>

                </div>

            </div>

        </div>

        <div class="col-md-6 mb-4">

            <div class="card h-100">

                <div class="card-body">

                    <h5 class="card-title">
                        Productos más vendidos
                    </h5>

                    <p class="card-text">
                        Permite consultar los productos con mayor cantidad de unidades vendidas.
                    </p>

                    <table class="table table-sm">

                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Unidades vendidas</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>Echeveria Elegans</td>
                                <td>18</td>
                            </tr>

                            <tr>
                                <td>Macetero Blanco</td>
                                <td>12</td>
                            </tr>

                            <tr>
                                <td>Tierra para Cactus</td>
                                <td>9</td>
                            </tr>

                        </tbody>

                    </table>

                    <button
                        type="button"
                        class="btn btn-primary"
                    >
                        Ver reporte
                    </button>

                </div>

            </div>

        </div>

        <div class="col-md-6 mb-4">

            <div class="card h-100">

                <div class="card-body">

                    <h5 class="card-title">
                        Pedidos por estado
                    </h5>

                    <p class="card-text">
                        Permite visualizar la cantidad de pedidos agrupados según su estado.
                    </p>

                    <table class="table table-sm">

                        <thead>
                            <tr>
                                <th>Estado</th>
                                <th>Cantidad</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>Pendiente</td>
                                <td>5</td>
                            </tr>

                            <tr>
                                <td>Confirmado</td>
                                <td>3</td>
                            </tr>

                            <tr>
                                <td>En preparación</td>
                                <td>2</td>
                            </tr>

                            <tr>
                                <td>Listo para retiro</td>
                                <td>4</td>
                            </tr>

                        </tbody>

                    </table>

                    <button
                        type="button"
                        class="btn btn-primary"
                    >
                        Ver reporte
                    </button>

                </div>

            </div>

        </div>

        <div class="col-md-6 mb-4">

            <div class="card h-100">

                <div class="card-body">

                    <h5 class="card-title">
                        Productos con bajo stock
                    </h5>

                    <p class="card-text">
                        Permite visualizar productos cuya existencia se encuentra en niveles bajos.
                    </p>

                    <table class="table table-sm">

                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Stock</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>Kalanchoe Tomentosa</td>
                                <td>2</td>
                            </tr>

                            <tr>
                                <td>Macetero pequeño</td>
                                <td>3</td>
                            </tr>

                            <tr>
                                <td>Sustrato para suculentas</td>
                                <td>1</td>
                            </tr>

                        </tbody>

                    </table>

                    <button type="button" class="btn btn-primary">
                        Ver reporte
                    </button>

                </div>

            </div>

        </div>

    </div>

@endsection
