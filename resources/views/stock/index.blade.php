
@extends('layouts.app')

@section('contenido')

<h2 class="mb-4">Movimientos de stock</h2>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card mb-4">
    <div class="card-header">
        Registrar movimiento
    </div>

    <div class="card-body">
        <form action="{{ route('stock.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Producto</label>

                    <select name="id_producto" class="form-select" required>
                        <option value="">Seleccione un producto</option>

                        @foreach($productos as $producto)
                            <option value="{{ $producto->id_producto }}"
                                @selected(old('id_producto') == $producto->id_producto)>
                                {{ $producto->nombre }} (Stock: {{ $producto->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tipo de movimiento</label>

                    <select name="tipo" id="tipo" class="form-select" required>
                        <option value="entrada" @selected(old('tipo') === 'entrada')>
                            Entrada
                        </option>
                        <option value="salida" @selected(old('tipo') === 'salida')>
                            Salida
                        </option>
                        <option value="ajuste" @selected(old('tipo') === 'ajuste')>
                            Ajuste
                        </option>
                    </select>
                </div>

                <div class="col-md-6" id="campoCantidad">
                    <label class="form-label">Cantidad</label>

                    <input
                        type="number"
                        name="cantidad"
                        class="form-control"
                        min="1"
                        max="65535"
                        value="{{ old('cantidad') }}"
                    >
                    <small class="text-muted">
                        Unidades que ingresan o salen del inventario.
                    </small>
                </div>

                <div class="col-md-6 d-none" id="campoAjuste">
                    <label class="form-label">Stock nuevo</label>

                    <input
                        type="number"
                        name="stock_objetivo"
                        class="form-control"
                        min="0"
                        max="65535"
                        value="{{ old('stock_objetivo') }}"
                    >
                    <small class="text-muted">
                        Cantidad final después del conteo físico.
                    </small>
                </div>

                <div class="col-12">
                    <label class="form-label">Motivo</label>

                    <textarea
                        name="motivo"
                        class="form-control"
                        rows="2"
                        maxlength="255"
                        required
                    >{{ old('motivo') }}</textarea>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        Registrar movimiento
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        Historial de movimientos
    </div>

    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Anterior</th>
                    <th>Nuevo</th>
                    <th>Responsable</th>
                    <th>Motivo</th>
                </tr>
            </thead>

            <tbody>
                @forelse($movimientos as $movimiento)
                    <tr>
                        <td>{{ $movimiento->fecha_movimiento }}</td>
                        <td>{{ $movimiento->producto?->nombre ?? 'Sin producto' }}</td>
                        <td>{{ ucfirst($movimiento->tipo) }}</td>
                        <td>{{ $movimiento->cantidad }}</td>
                        <td>{{ $movimiento->stock_anterior }}</td>
                        <td>{{ $movimiento->stock_nuevo }}</td>
                        <td>{{ $movimiento->usuario?->nombre ?? 'Sin usuario' }}</td>
                        <td>{{ $movimiento->motivo }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Todavía no hay movimientos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $movimientos->links('pagination::bootstrap-5') }}
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tipo = document.getElementById('tipo');
        const campoCantidad = document.getElementById('campoCantidad');
        const campoAjuste = document.getElementById('campoAjuste');

        function actualizarCampos() {
            const esAjuste = tipo.value === 'ajuste';

            campoCantidad.classList.toggle('d-none', esAjuste);
            campoAjuste.classList.toggle('d-none', !esAjuste);
        }

        tipo.addEventListener('change', actualizarCampos);
        actualizarCampos();
    });
</script>

@endsection
