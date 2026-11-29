
@extends('layouts.app')

@section('contenido')

<div class="mb-4">
    <h2>Pedidos</h2>
    <p class="text-muted">
        Consulta y administra los pedidos realizados por los clientes.
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card mb-4">
    <div class="card-body">

        <form action="{{ route('pedidos.index') }}" method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label">Código del pedido</label>

                    <input
                        type="text"
                        name="codigo"
                        class="form-control"
                        value="{{ request('codigo') }}"
                        placeholder="Buscar código"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Cliente</label>

                    <input
                        type="text"
                        name="cliente"
                        class="form-control"
                        value="{{ request('cliente') }}"
                        placeholder="Nombre del cliente"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label">Estado</label>

                    <select name="estado" class="form-select">
                        <option value="">Todos</option>

                        @foreach(['pendiente', 'confirmado', 'completado', 'cancelado', 'vencido'] as $estado)
                            <option
                                value="{{ $estado }}"
                                @selected(request('estado') === $estado)
                            >
                                {{ ucfirst($estado) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Desde</label>

                    <input
                        type="date"
                        name="desde"
                        class="form-control"
                        value="{{ request('desde') }}"
                    >
                </div>

                <div class="col-md-2">
                    <label class="form-label">Hasta</label>

                    <input
                        type="date"
                        name="hasta"
                        class="form-control"
                        value="{{ request('hasta') }}"
                    >
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Buscar
                    </button>

                    <a
                        href="{{ route('pedidos.index') }}"
                        class="btn btn-outline-secondary"
                    >
                        Limpiar
                    </a>
                </div>

            </div>

        </form>

    </div>
</div>

<div class="card">
    <div class="card-body table-responsive">

        <table class="table table-striped align-middle">

            <thead>
                <tr>
                    <th>Código</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Vencimiento</th>
                    <th>Estado</th>
                    <th>Total</th>
                    <th>Responsable</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pedidos as $pedido)

                    @php
                        $estado = $pedido->estadoActual();

                        $color = match($estado) {
                            'pendiente' => 'warning',
                            'confirmado' => 'primary',
                            'completado' => 'success',
                            'cancelado' => 'danger',
                            default => 'secondary'
                        };
                    @endphp

                    <tr>
                        <td>{{ $pedido->codigo_pedido }}</td>

                        <td>{{ $pedido->cliente->nombre }}</td>

                        <td>
                            {{ $pedido->fecha_creacion->timezone('America/Santiago')->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $pedido->fecha_vencimiento->timezone('America/Santiago')->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            <span class="badge bg-{{ $color }}">
                                {{ ucfirst($estado) }}
                            </span>
                        </td>

                        <td>
                            ${{ number_format($pedido->total, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $pedido->responsable?->nombre ?? 'Sin asignar' }}
                        </td>

                        <td>
                            <a
                                href="{{ route('pedidos.show', $pedido) }}"
                                class="btn btn-sm btn-outline-primary"
                            >
                                Ver detalle
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            No se encontraron pedidos.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        {{ $pedidos->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection
