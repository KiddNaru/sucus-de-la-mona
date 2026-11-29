<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;

class InicioController extends Controller
{
    public function index()
    {
        $productos = Producto::with('categoria')
            ->where('activo', true)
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
            ], 'cantidad')
            ->orderByDesc('id_producto')
            ->get()
            ->filter(function ($producto) {
                return (int) $producto->stock >
                    (int) ($producto->stock_reservado ?? 0);
            })
            ->take(4);

        return view('inicio', compact('productos'));
    }
}
