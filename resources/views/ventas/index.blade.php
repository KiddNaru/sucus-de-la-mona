@extends('layouts.app')

@section('contenido')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h2>Ventas</h2>

        <p class="text-muted mb-0">
            Consulta las ventas registradas en el sistema.
        </p>
    </div>

    <a href="{{ route('ventas.create') }}" class="btn btn-success">
        Registrar venta presencial
    </a>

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

        <form action="{{ route('ventas.index') }}" method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-md-2">

                    <label class="form-label">ID venta</label>

                    <input
                        type="number"
                        name="id_venta"
                        class="form-control"
                        min="1"
                        value="{{ request('id_venta') }}"
                    >

                </div>

                <div class="col-md-3">

                    <label class="form-label">Código de pedido</label>

                    <input
                        type="text"
                        name="codigo"
                        class="form-control"
                        value="{{ request('codigo') }}"
                        placeholder="Código asociado"
                    >

                </div>

                <div class="col-md-3">

                    <label class="form-label">Tipo de venta</label>

                    <select name="tipo" class="form-select">

                        <option value="">Todas</option>

                        <option
                            value="pedido"
                            @selected(request('tipo') === 'pedido')
                        >
                            Desde pedido
                        </option>

                        <option
                            value="presencial"
                            @selected(request('tipo') === 'presencial')
                        >
                            Presencial
                        </option>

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
                        href="{{ route('ventas.index') }}"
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
                    <th>ID venta</th>
                    <th>Fecha</th>
                    <th>Tipo de venta</th>
                    <th>Pedido asociado</th>
                    <th>Responsable</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($ventas as $venta)

                    <tr>
                        <td>{{ $venta->id_venta }}</td>

                        <td>
                            {{ $venta->fecha_venta->timezone('America/Santiago')->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            @if($venta->id_pedido)
                                <span class="badge bg-primary">Pedido</span>
                            @else
                                <span class="badge bg-success">Presencial</span>
                            @endif
                        </td>

                        <td>
                            {{ $venta->pedido?->codigo_pedido ?? 'No aplica' }}
                        </td>

                        <td>{{ $venta->usuario->nombre }}</td>

                        <td>
                            ${{ number_format($venta->total, 0, ',', '.') }}
                        </td>

                        <td>
                            <a
                                href="{{ route('ventas.show', $venta) }}"
                                class="btn btn-sm btn-outline-primary"
                            >
                                Ver detalle
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            No hay ventas registradas.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        {{ $ventas->links('pagination::bootstrap-5') }}

    </div>
</div>

@endsection
