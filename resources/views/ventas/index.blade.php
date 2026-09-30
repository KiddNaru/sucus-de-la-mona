@extends('layouts.app')

@section('titulo', 'Ventas')

@section('contenido')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Ventas</h1>

        <button type="button" class="btn btn-primary">
            Registrar venta
        </button>
    </div>

    <div class="card">
        <div class="card-body">

            <table class="table table-striped align-middle">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Pedido</th>
                        <th>Responsable</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <tr>
                        <td>1</td>
                        <td>25-09-2026</td>
                        <td>Fernanda Soto</td>
                        <td>PED-0003</td>
                        <td>Administrador Principal</td>
                        <td>$18.990</td>
                        <td>
                            <button type="button" class="btn btn-info btn-sm">
                                Ver
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>24-09-2026</td>
                        <td>Javier López</td>
                        <td>Venta directa</td>
                        <td>Administrador Principal</td>
                        <td>$9.990</td>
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
