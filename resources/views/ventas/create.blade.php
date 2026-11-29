@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Registrar venta presencial</h2>

    <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary">
        Volver
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card">

    <div class="card-header">
        Productos de la venta
    </div>

    <div class="card-body">

        <form action="{{ route('ventas.store') }}" method="POST" id="formVenta">

            @csrf

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th style="min-width: 250px;">Producto</th>
                            <th>Disponible</th>
                            <th>Precio unitario</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th>Acción</th>
                        </tr>
                    </thead>

                    <tbody id="filasProductos"></tbody>

                </table>

            </div>

            <button
                type="button"
                class="btn btn-outline-primary"
                id="agregarProducto"
            >
                + Agregar producto
            </button>

            <hr>

            <div class="text-end">

                <h3>
                    Total: <span id="totalVenta">$0</span>
                </h3>

                <button type="submit" class="btn btn-success mt-3">
                    Registrar venta
                </button>

            </div>

        </form>

    </div>

</div>

<template id="plantillaProducto">

    <tr>

        <td>

            <select class="form-select producto" required>

                <option value="">Seleccione un producto</option>

                @foreach($productos as $producto)

                    @php
                        $disponibles = max(
                            0,
                            (int) $producto->stock -
                            (int) ($producto->stock_reservado ?? 0)
                        );
                    @endphp

                    @if($disponibles > 0)

                        <option
                            value="{{ $producto->id_producto }}"
                            data-precio="{{ $producto->precio }}"
                            data-stock="{{ $disponibles }}"
                        >
                            {{ $producto->nombre }}
                        </option>

                    @endif

                @endforeach

            </select>

        </td>

        <td class="disponible">0</td>

        <td class="precio">$0</td>

        <td>

            <input
                type="number"
                class="form-control cantidad"
                min="1"
                value="1"
                style="width: 90px;"
                required
            >

        </td>

        <td class="subtotal">$0</td>

        <td>

            <button type="button" class="btn btn-sm btn-outline-danger eliminar">
                Eliminar
            </button>

        </td>

    </tr>

</template>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const filas = document.getElementById('filasProductos');
        const plantilla = document.getElementById('plantillaProducto');
        const botonAgregar = document.getElementById('agregarProducto');
        const totalVenta = document.getElementById('totalVenta');
        const formulario = document.getElementById('formVenta');

        const productosAnteriores = @js(old('productos', []));

        const formatoMoneda = new Intl.NumberFormat('es-CL', {
            style: 'currency',
            currency: 'CLP',
            maximumFractionDigits: 0
        });

        function actualizarTotal() {

            let total = 0;

            filas.querySelectorAll('tr').forEach(function (fila, indice) {

                const producto = fila.querySelector('.producto');
                const cantidad = fila.querySelector('.cantidad');
                const opcion = producto.options[producto.selectedIndex];

                const precio = Number(opcion?.dataset.precio || 0);
                const stock = Number(opcion?.dataset.stock || 0);
                const unidades = Number(cantidad.value || 0);

                producto.name = `productos[${indice}][id_producto]`;
                cantidad.name = `productos[${indice}][cantidad]`;

                cantidad.max = stock;

                const subtotal = precio * unidades;

                fila.querySelector('.disponible').textContent = stock;
                fila.querySelector('.precio').textContent =
                    formatoMoneda.format(precio);

                fila.querySelector('.subtotal').textContent =
                    formatoMoneda.format(subtotal);

                total += subtotal;

            });

            totalVenta.textContent = formatoMoneda.format(total);
        }

        function agregarFila(datos = null) {

            if (filas.children.length >= 100) {
                return;
            }

            const fila = plantilla.content.cloneNode(true);

            if (datos) {
                fila.querySelector('.producto').value =
                    datos.id_producto || '';

                fila.querySelector('.cantidad').value =
                    datos.cantidad || 1;
            }

            filas.appendChild(fila);

            actualizarTotal();
        }

        botonAgregar.addEventListener('click', function () {
            agregarFila();
        });

        filas.addEventListener('change', actualizarTotal);
        filas.addEventListener('input', actualizarTotal);

        filas.addEventListener('click', function (evento) {

            if (evento.target.closest('.eliminar')) {

                evento.target.closest('tr').remove();

                if (filas.children.length === 0) {
                    agregarFila();
                }

                actualizarTotal();
            }
        });

        formulario.addEventListener('submit', function (evento) {

            const seleccionados = Array.from(
                filas.querySelectorAll('.producto')
            ).map(function (producto) {
                return producto.value;
            });

            if (new Set(seleccionados).size !== seleccionados.length) {

                evento.preventDefault();

                alert(
                    'No puedes seleccionar el mismo producto dos veces. ' +
                    'Modifica su cantidad en una sola fila.'
                );

                return;
            }

            if (!confirm('¿Confirmas el registro de esta venta?')) {

                evento.preventDefault();

                return;
            }

            formulario.querySelector('button[type="submit"]').disabled = true;
        });

        if (productosAnteriores && Object.keys(productosAnteriores).length > 0) {

            Object.values(productosAnteriores).forEach(function (datos) {
                agregarFila(datos);
            });

        } else {

            agregarFila();
        }

    });
</script>

@endsection
