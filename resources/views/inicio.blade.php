@extends('layouts.publico')

@section('titulo', 'Inicio - Suculentas de la Mona')

@section('contenido')

<style>
    .portada {
        background-color: #e4ede2;
        border-radius: 16px;
        padding: 65px 35px;
    }

    .portada h1 {
        color: #315c40;
        font-weight: 700;
    }

    .paso-pedido {
        background-color: #ffffff;
        border: 1px solid #e0e5df;
        border-radius: 12px;
        padding: 25px;
        height: 100%;
    }

    .numero-paso {
        background-color: #315c40;
        color: white;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin: 0 auto 15px;
    }
</style>

{{-- PRESENTACION --}}

<section class="portada text-center mb-5">

    <h1 class="display-5 mb-3">
        Suculentas de la Mona
    </h1>

    <p class="lead mb-4">
        Descubre nuestras suculentas, maceteros y productos
        para darle vida a tus espacios.
    </p>

    <div class="d-flex flex-wrap justify-content-center gap-2">

        <a href="{{ route('catalogo.index') }}" class="btn btn-success btn-lg">
            Explorar catálogo
        </a>

        <a href="{{ route('pedido.consultar') }}" class="btn btn-outline-success btn-lg">
            Consultar mi pedido
        </a>

    </div>

</section>

{{-- PRODUCTOS --}}

<section class="mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Descubre nuestros productos</h2>

        <a href="{{ route('catalogo.index') }}" class="btn btn-outline-success">
            Ver catálogo
        </a>

    </div>

    <div class="row g-4">

        @forelse($productos as $producto)

            @php
                $disponibles = max(
                    0,
                    (int) $producto->stock -
                    (int) ($producto->stock_reservado ?? 0)
                );
            @endphp

            <div class="col-sm-6 col-lg-3">

                <div class="card h-100 shadow-sm">

                    @if($producto->imagen)

                        <img
                            src="{{ asset('storage/' . $producto->imagen) }}"
                            alt="{{ $producto->nombre }}"
                            class="card-img-top producto-imagen"
                        >

                    @else

                        <div class="producto-sin-imagen">
                            Sin imagen
                        </div>

                    @endif

                    <div class="card-body d-flex flex-column">

                        <h5>{{ $producto->nombre }}</h5>

                        <p class="text-muted small">
                            {{ $producto->categoria->nombre }}
                        </p>

                        <h4 class="text-success">
                            ${{ number_format($producto->precio, 0, ',', '.') }}
                        </h4>

                        <p class="text-success small">
                            {{ $disponibles }} unidades disponibles
                        </p>

                        <a
                            href="{{ route('catalogo.show', $producto) }}"
                            class="btn btn-outline-success mt-auto"
                        >
                            Ver producto
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-info">
                    Actualmente no hay productos disponibles.
                    Visita nuestro catálogo próximamente.
                </div>

            </div>

        @endforelse

    </div>

</section>

{{-- COMO REALIZAR UN PEDIDO --}}

<section class="mb-5">

    <h2 class="text-center mb-4">
        ¿Cómo realizar un pedido?
    </h2>

    <div class="row g-3 text-center">

        <div class="col-md-3">

            <div class="paso-pedido">

                <div class="numero-paso">1</div>

                <h5>Explora</h5>

                <p class="text-muted mb-0">
                    Revisa nuestro catálogo y selecciona
                    los productos que te interesan.
                </p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="paso-pedido">

                <div class="numero-paso">2</div>

                <h5>Arma tu pedido</h5>

                <p class="text-muted mb-0">
                    Agrega los productos y selecciona
                    las cantidades que necesitas.
                </p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="paso-pedido">

                <div class="numero-paso">3</div>

                <h5>Confirma</h5>

                <p class="text-muted mb-0">
                    Ingresa tus datos y recibe el código
                    de seguimiento de tu pedido.
                </p>

            </div>

        </div>

        <div class="col-md-3">

            <div class="paso-pedido">

                <div class="numero-paso">4</div>

                <h5>Consulta tu reserva</h5>

                <p class="text-muted mb-0">
                    Consulta el estado de tu pedido.
                    La reserva estará vigente durante siete días.
                </p>

            </div>

        </div>

    </div>

</section>

{{-- CONSULTA DE PEDIDOS --}}

<section class="card shadow-sm">

    <div class="card-body text-center p-4">

        <h3>¿Ya realizaste un pedido?</h3>

        <p class="text-muted">
            Utiliza tu código para conocer el estado de tu reserva.
        </p>

        <form action="{{ route('pedido.consultar') }}" method="GET">

            <div class="row g-2 justify-content-center">

                <div class="col-md-5">

                    <input
                        type="text"
                        name="codigo"
                        class="form-control"
                        aria-label="Código del pedido"
                        placeholder="PED-XXXXXXXXXXXX"
                        maxlength="20"
                        required
                    >

                </div>

                <div class="col-md-auto">

                    <button type="submit" class="btn btn-success w-100">
                        Consultar pedido
                    </button>

                </div>

            </div>

        </form>

    </div>

</section>

@endsection
