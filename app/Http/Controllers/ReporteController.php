<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Pedido;
use App\Models\Producto;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'desde' => 'nullable|date_format:Y-m-d',
            'hasta' => 'nullable|date_format:Y-m-d'
        ]);

        $hoy = CarbonImmutable::now('America/Santiago');

        $desde = $request->input('desde') ?? $hoy->startOfMonth()->toDateString();
        $hasta = $request->input('hasta') ?? $hoy->toDateString();

        $stockMaximo = 5;

        if ($desde > $hasta) {
            throw ValidationException::withMessages([
                'hasta' => 'La fecha final no puede ser anterior a la inicial.'
            ]);
        }

        $inicio = CarbonImmutable::parse($desde, 'America/Santiago')
            ->startOfDay()
            ->setTimezone(config('app.timezone'));

        $fin = CarbonImmutable::parse($hasta, 'America/Santiago')
            ->startOfDay()
            ->addDay()
            ->setTimezone(config('app.timezone'));


        $ventas = Venta::where('fecha_venta', '>=', $inicio)
            ->where('fecha_venta', '<', $fin)
            ->get(['fecha_venta', 'total']);

        $totalVentas = $ventas->sum('total');

        $cantidadVentas = $ventas->count();

        $ticketPromedio = $cantidadVentas > 0
            ? round($totalVentas / $cantidadVentas)
            : 0;

        $ventasPorDia = $ventas->groupBy(function ($venta) {
            return $venta->fecha_venta
                ->timezone('America/Santiago')
                ->format('Y-m-d');
        })->map(function ($ventasDia) {
            return [
                'cantidad' => $ventasDia->count(),
                'total' => $ventasDia->sum('total')
            ];
        })->sortKeys();


        $productosVendidos = DB::table('detalle_venta')
            ->join(
                'ventas',
                'ventas.id_venta',
                '=',
                'detalle_venta.id_venta'
            )
            ->join(
                'productos',
                'productos.id_producto',
                '=',
                'detalle_venta.id_producto'
            )
            ->where('ventas.fecha_venta', '>=', $inicio)
            ->where('ventas.fecha_venta', '<', $fin)
            ->select(
                'productos.id_producto',
                'productos.nombre'
            )
            ->selectRaw('SUM(detalle_venta.cantidad) AS unidades')
            ->selectRaw('SUM(detalle_venta.subtotal) AS ingresos')
            ->groupBy(
                'productos.id_producto',
                'productos.nombre'
            )
            ->orderByDesc('unidades')
            ->orderByDesc('ingresos')
            ->limit(10)
            ->get();


        $pedidos = Pedido::where('fecha_creacion', '>=', $inicio)
            ->where('fecha_creacion', '<', $fin)
            ->get(['estado', 'fecha_vencimiento']);

        $pedidosPorEstado = $pedidos->countBy(function ($pedido) {
            return $pedido->estadoActual();
        });

        $estados = [
            'pendiente',
            'confirmado',
            'completado',
            'cancelado',
            'vencido'
        ];

        $totalPedidos = $pedidos->count();


        $productosBajoStock = Producto::with('categoria')
            ->where('activo', true)
            ->withSum([
                'detallesPedido as stock_reservado' => function ($consulta) {
                    $consulta->whereHas('pedido', function ($pedido) {
                        $pedido->whereIn('estado', Pedido::ESTADOS_RESERVA)
                            ->where('fecha_vencimiento', '>', now());
                    });
                }
            ], 'cantidad')
            ->get()
            ->map(function ($producto) {

                $reservado = (int) ($producto->stock_reservado ?? 0);

                $disponible = max(
                    0,
                    (int) $producto->stock - $reservado
                );

                return [
                    'producto' => $producto,
                    'reservado' => $reservado,
                    'disponible' => $disponible
                ];
            })
            ->filter(function ($item) use ($stockMaximo) {
                return $item['disponible'] <= $stockMaximo;
            })
            ->sortBy('disponible')
            ->values();

        return view('reportes.index', compact(
            'desde',
            'hasta',
            'stockMaximo',
            'totalVentas',
            'cantidadVentas',
            'ticketPromedio',
            'ventasPorDia',
            'productosVendidos',
            'pedidosPorEstado',
            'estados',
            'totalPedidos',
            'productosBajoStock'
        ));
    }
}
