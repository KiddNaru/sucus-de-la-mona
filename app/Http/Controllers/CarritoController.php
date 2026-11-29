<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Models\Pedido;

class CarritoController extends Controller
{
    
    private function consultarProductos()
    {
        return Producto::where('activo', true)
            ->whereHas('categoria', function ($consulta) {
                $consulta->where('activo', true);
            })
            ->withSum([
                'detallesPedido as stock_reservado' => function ($consulta) {
                    $consulta->whereHas('pedido', function ($pedido) {
                        $pedido->whereIn('estado', Pedido::ESTADOS_RESERVA)
                            ->where('fecha_vencimiento', '>', now());
                    });
                }
            ], 'cantidad');
    }


    private function obtenerDisponibles(Producto $producto): int
    {
        return max(
            0,
            (int) $producto->stock - (int) ($producto->stock_reservado ?? 0)
        );
    }

    public function index()
    {
        $carrito = session('carrito', []);

        $productos = $this->consultarProductos()
            ->whereIn('id_producto', array_keys($carrito))
            ->orderBy('nombre')
            ->get();

        $carritoValido = [];
        $items = [];
        $total = 0;

        foreach ($productos as $producto) {
            $cantidad = (int) $carrito[$producto->id_producto];
            $disponibles = $this->obtenerDisponibles($producto);
            $subtotal = $producto->precio * $cantidad;

            $carritoValido[$producto->id_producto] = $cantidad;

            $items[] = [
                'producto' => $producto,
                'cantidad' => $cantidad,
                'disponibles' => $disponibles,
                'subtotal' => $subtotal
            ];

            $total += $subtotal;
        }

        if (count($carritoValido) !== count($carrito)) {
            session(['carrito' => $carritoValido]);
        }

        return view('carrito.index', compact('items', 'total'));
    }

    public function agregar(Request $request)
    {
        $datos = $request->validate([
            'id_producto' => 'required|integer|exists:productos,id_producto',
            'cantidad' => 'required|integer|min:1|max:65535'
        ]);

        $producto = $this->consultarProductos()
            ->where('id_producto', $datos['id_producto'])
            ->first();

        if (!$producto) {
            return back()->withErrors([
                'carrito' => 'El producto no está disponible en el catálogo.'
            ]);
        }

        $carrito = session('carrito', []);

        $cantidadActual = (int) ($carrito[$producto->id_producto] ?? 0);
        $cantidadNueva = $cantidadActual + (int) $datos['cantidad'];

        if ($cantidadNueva > $this->obtenerDisponibles($producto)) {
            return back()->withErrors([
                'cantidad' => 'La cantidad solicitada supera las unidades disponibles.'
            ]);
        }

        $carrito[$producto->id_producto] = $cantidadNueva;

        session(['carrito' => $carrito]);

        return redirect()
            ->route('carrito.index')
            ->with('success', 'Producto agregado al pedido.');
    }

    public function actualizar(Request $request, int $producto)
    {
        $datos = $request->validate([
            'cantidad' => 'required|integer|min:1|max:65535'
        ]);

        $carrito = session('carrito', []);

        if (!isset($carrito[$producto])) {
            return redirect()->route('carrito.index');
        }

        $productoEncontrado = $this->consultarProductos()
            ->where('id_producto', $producto)
            ->first();

        if (!$productoEncontrado) {
            return redirect()
                ->route('carrito.index')
                ->withErrors([
                    'carrito' => 'El producto ya no está disponible.'
                ]);
        }

        if ($datos['cantidad'] > $this->obtenerDisponibles($productoEncontrado)) {
            return back()->withErrors([
                'cantidad' => 'La cantidad supera las existencias disponibles.'
            ]);
        }

        $carrito[$producto] = (int) $datos['cantidad'];

        session(['carrito' => $carrito]);

        return redirect()
            ->route('carrito.index')
            ->with('success', 'Cantidad actualizada correctamente.');
    }

    public function eliminar(int $producto)
    {
        $carrito = session('carrito', []);

        unset($carrito[$producto]);

        session(['carrito' => $carrito]);

        return redirect()
            ->route('carrito.index')
            ->with('success', 'Producto eliminado del pedido.');
    }
}
