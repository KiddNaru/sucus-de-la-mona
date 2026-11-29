<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Venta;
use Carbon\CarbonImmutable;

class DashboardController extends Controller
{
    public function index()
    {
        $ahora = now();

        $hoy = CarbonImmutable::now('America/Santiago');

        $inicioDia = $hoy->startOfDay()
            ->setTimezone(config('app.timezone'));

        $finDia = $hoy->startOfDay()
            ->addDay()
            ->setTimezone(config('app.timezone'));

        $ventasHoy = Venta::where('fecha_venta', '>=', $inicioDia)
            ->where('fecha_venta', '<', $finDia);

        $totalVentasHoy = (clone $ventasHoy)->sum('total');

        $cantidadVentasHoy = (clone $ventasHoy)->count();

        $pedidosPendientes = Pedido::where('estado', 'pendiente')
            ->where('fecha_vencimiento', '>', $ahora)
            ->count();

        $pedidosConfirmados = Pedido::whereIn('estado', [
                'confirmado',
                'en_preparacion',
                'listo_para_retiro'
            ])
            ->where('fecha_vencimiento', '>', $ahora)
            ->count();

        $productos = Producto::where('activo', true)
            ->withSum([
                'detallesPedido as stock_reservado' => function ($consulta) use ($ahora) {
                    $consulta->whereHas('pedido', function ($pedido) use ($ahora) {
                        $pedido->whereIn('estado', Pedido::ESTADOS_RESERVA)
                            ->where('fecha_vencimiento', '>', $ahora);
                    });
                }
            ], 'cantidad')
            ->get();

        $productosActivos = $productos->count();

        $productosBajoStock = $productos->filter(function ($producto) {

            $disponible = max(
                0,
                (int) $producto->stock -
                (int) ($producto->stock_reservado ?? 0)
            );

            return $disponible <= 5;

        })->count();

        $ultimosPedidos = Pedido::with('cliente')
            ->orderByDesc('fecha_creacion')
            ->orderByDesc('id_pedido')
            ->limit(5)
            ->get();

        $ultimasVentas = Venta::with('usuario')
            ->orderByDesc('fecha_venta')
            ->orderByDesc('id_venta')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalVentasHoy',
            'cantidadVentasHoy',
            'pedidosPendientes',
            'pedidosConfirmados',
            'productosActivos',
            'productosBajoStock',
            'ultimosPedidos',
            'ultimasVentas'
        ));
    }
}
