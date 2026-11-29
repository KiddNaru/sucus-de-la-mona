<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\MovimientoStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VentaController extends Controller
{

    public function index(Request $request)
    {
        $request->validate([
            'id_venta' => 'nullable|integer|min:1',
            'codigo' => 'nullable|string|max:20',
            'tipo' => 'nullable|in:pedido,presencial',
            'desde' => 'nullable|date_format:Y-m-d',
            'hasta' => 'nullable|date_format:Y-m-d'
        ]);

        if (
            $request->filled('desde') &&
            $request->filled('hasta') &&
            $request->desde > $request->hasta
        ) {
            throw ValidationException::withMessages([
                'hasta' => 'La fecha final no puede ser anterior a la inicial.'
            ]);
        }

        $consulta = Venta::with(['usuario', 'pedido']);

        if ($request->filled('id_venta')) {
            $consulta->where('id_venta', $request->id_venta);
        }

        if ($request->filled('codigo')) {
            $consulta->whereHas('pedido', function ($pedido) use ($request) {
                $pedido->where(
                    'codigo_pedido',
                    'like',
                    '%' . $request->codigo . '%'
                );
            });
        }

        if ($request->tipo === 'pedido') {
            $consulta->whereNotNull('id_pedido');
        }

        if ($request->tipo === 'presencial') {
            $consulta->whereNull('id_pedido');
        }

        if ($request->filled('desde')) {

            $desde = \Carbon\Carbon::parse(
                $request->desde,
                'America/Santiago'
            )->startOfDay()->setTimezone(config('app.timezone'));

            $consulta->where('fecha_venta', '>=', $desde);
        }

        if ($request->filled('hasta')) {

            $hasta = \Carbon\Carbon::parse(
                $request->hasta,
                'America/Santiago'
            )->startOfDay()->addDay()->setTimezone(config('app.timezone'));

            $consulta->where('fecha_venta', '<', $hasta);
        }

        $ventas = $consulta
            ->orderByDesc('fecha_venta')
            ->orderByDesc('id_venta')
            ->paginate(15)
            ->withQueryString();

        return view('ventas.index', compact('ventas'));
    }


    public function show(Venta $venta)
    {
        $venta->load([
            'usuario',
            'pedido',
            'detalles.producto'
        ]);

        return view('ventas.show', compact('venta'));
    }

    public function registrarDesdePedido(Pedido $pedido)
    {
        $venta = DB::transaction(function () use ($pedido) {

            
            $pedidoActual = Pedido::where('id_pedido', $pedido->id_pedido)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pedidoActual->estadoActual() !== 'listo_para_retiro') {
                throw ValidationException::withMessages([
                    'venta' => 'Solo se pueden vender pedidos listos para retiro y vigentes.'
                ]);
            }

            $detalles = $pedidoActual->detalles()
                ->orderBy('id_producto')
                ->lockForUpdate()
                ->get();

            if ($detalles->isEmpty()) {
                throw ValidationException::withMessages([
                    'venta' => 'El pedido no contiene productos.'
                ]);
            }

            $ids = $detalles->pluck('id_producto')->toArray();

            
            $productos = Producto::whereIn('id_producto', $ids)
                ->orderBy('id_producto')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_producto');

            if ($productos->count() !== count($ids)) {
                throw ValidationException::withMessages([
                    'venta' => 'Uno o más productos del pedido no existen.'
                ]);
            }

            $ahora = now();

            if ($pedidoActual->fecha_vencimiento->lte($ahora)) {
                throw ValidationException::withMessages([
                    'venta' => 'La reserva del pedido ha vencido.'
                ]);
            }

            if (Venta::where('id_pedido', $pedidoActual->id_pedido)->exists()) {
                throw ValidationException::withMessages([
                    'venta' => 'Este pedido ya tiene una venta registrada.'
                ]);
            }

            
            $otrasReservas = DB::table('detalle_pedido')
                ->join('pedidos', 'pedidos.id_pedido', '=', 'detalle_pedido.id_pedido')
                ->whereIn('detalle_pedido.id_producto', $ids)
                ->where('pedidos.id_pedido', '!=', $pedidoActual->id_pedido)
                ->whereIn('pedidos.estado', Pedido::ESTADOS_RESERVA)
                ->where('pedidos.fecha_vencimiento', '>', $ahora)
                ->select('detalle_pedido.id_producto')
                ->selectRaw('SUM(detalle_pedido.cantidad) AS reservado')
                ->groupBy('detalle_pedido.id_producto')
                ->pluck('reservado', 'id_producto');

            $total = 0;

            foreach ($detalles as $detalle) {

                $producto = $productos[$detalle->id_producto];

                $reservado = (int) ($otrasReservas[$detalle->id_producto] ?? 0);

                $disponible = (int) $producto->stock - $reservado;

                if ($detalle->cantidad < 1 || $detalle->cantidad > $disponible) {
                    throw ValidationException::withMessages([
                        'venta' => 'Stock insuficiente para ' . $producto->nombre
                    ]);
                }

                $subtotal = (int) $detalle->precio_unitario
                    * (int) $detalle->cantidad;

                if ($subtotal !== (int) $detalle->subtotal) {
                    throw ValidationException::withMessages([
                        'venta' => 'Existe una inconsistencia en el detalle del pedido.'
                    ]);
                }

                $total += $subtotal;
            }

            if ($total !== (int) $pedidoActual->total || $total > 4294967295) {
                throw ValidationException::withMessages([
                    'venta' => 'El total del pedido no es válido.'
                ]);
            }

            
            $venta = Venta::create([
                'id_usuario' => Auth::id(),
                'id_pedido' => $pedidoActual->id_pedido,
                'fecha_venta' => $ahora,
                'total' => $total
            ]);

            foreach ($detalles as $detalle) {

                $producto = $productos[$detalle->id_producto];

                
                $venta->detalles()->create([
                    'id_producto' => $detalle->id_producto,
                    'cantidad' => $detalle->cantidad,
                    'precio_unitario' => $detalle->precio_unitario,
                    'subtotal' => $detalle->subtotal
                ]);

                
                $stockAnterior = (int) $producto->stock;
                $stockNuevo = $stockAnterior - (int) $detalle->cantidad;

                $producto->stock = $stockNuevo;
                $producto->save();

                
                MovimientoStock::create([
                    'id_producto' => $producto->id_producto,
                    'id_usuario' => Auth::id(),
                    'tipo' => 'salida',
                    'cantidad' => $detalle->cantidad,
                    'stock_anterior' => $stockAnterior,
                    'stock_nuevo' => $stockNuevo,
                    'motivo' => 'Venta del pedido ' . $pedidoActual->codigo_pedido
                ]);
            }

            
            $pedidoActual->estado = 'completado';
            $pedidoActual->id_usuario_responsable = Auth::id();
            $pedidoActual->save();

            return $venta;

        }, 3);

        return redirect()
            ->route('ventas.show', $venta)
            ->with('success', 'Venta registrada correctamente.');
    }


    public function create()
    {
        $productos = Producto::where('activo', true)
            ->withSum([
                'detallesPedido as stock_reservado' => function ($consulta) {
                    $consulta->whereHas('pedido', function ($pedido) {
                        $pedido->whereIn('estado', Pedido::ESTADOS_RESERVA)
                            ->where('fecha_vencimiento', '>', now());
                    });
                }
            ], 'cantidad')
            ->orderBy('nombre')
            ->get();

        return view('ventas.create', compact('productos'));
    }


    public function store(Request $request)
    {
        $datos = $request->validate([
            'productos' => 'required|array|min:1|max:100',
            'productos.*.id_producto' => 'required|integer|distinct|exists:productos,id_producto',
            'productos.*.cantidad' => 'required|integer|min:1|max:65535'
        ]);

        $items = collect($datos['productos'])
            ->keyBy('id_producto');

        $ids = $items->keys()->map(function ($id) {
            return (int) $id;
        })->sort()->values()->toArray();

        $venta = DB::transaction(function () use ($items, $ids) {

            $productos = Producto::whereIn('id_producto', $ids)
                ->where('activo', true)
                ->orderBy('id_producto')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_producto');

            if ($productos->count() !== count($ids)) {
                throw ValidationException::withMessages([
                    'venta' => 'Uno o más productos no están disponibles.'
                ]);
            }

            $ahora = now();

            $reservas = DB::table('detalle_pedido')
                ->join(
                    'pedidos',
                    'pedidos.id_pedido',
                    '=',
                    'detalle_pedido.id_pedido'
                )
                ->whereIn('detalle_pedido.id_producto', $ids)
                ->whereIn('pedidos.estado', Pedido::ESTADOS_RESERVA)
                ->where('pedidos.fecha_vencimiento', '>', $ahora)
                ->select('detalle_pedido.id_producto')
                ->selectRaw('SUM(detalle_pedido.cantidad) AS reservado')
                ->groupBy('detalle_pedido.id_producto')
                ->pluck('reservado', 'id_producto');

            $total = 0;
            $detalles = [];

            foreach ($ids as $id) {

                $producto = $productos[$id];

                $cantidad = (int) $items[$id]['cantidad'];

                $reservado = (int) ($reservas[$id] ?? 0);

                $disponible = max(
                    0,
                    (int) $producto->stock - $reservado
                );

                if ($cantidad > $disponible) {
                    throw ValidationException::withMessages([
                        'venta' => 'Stock insuficiente para '
                            . $producto->nombre
                            . '. Disponibles: ' . $disponible
                    ]);
                }

                $precio = (int) $producto->precio;
                $subtotal = $precio * $cantidad;

                $total += $subtotal;

                if ($subtotal > 4294967295 || $total > 4294967295) {
                    throw ValidationException::withMessages([
                        'venta' => 'El importe supera el máximo permitido.'
                    ]);
                }

                $detalles[] = [
                    'id_producto' => $id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                    'subtotal' => $subtotal
                ];
            }

            $venta = Venta::create([
                'id_usuario' => Auth::id(),
                'id_pedido' => null,
                'fecha_venta' => $ahora,
                'total' => $total
            ]);

            foreach ($detalles as $detalle) {

                $producto = $productos[$detalle['id_producto']];

                $venta->detalles()->create($detalle);

                $stockAnterior = (int) $producto->stock;

                $stockNuevo = $stockAnterior - $detalle['cantidad'];

                $producto->stock = $stockNuevo;
                $producto->save();

                MovimientoStock::create([
                    'id_producto' => $producto->id_producto,
                    'id_usuario' => Auth::id(),
                    'tipo' => 'salida',
                    'cantidad' => $detalle['cantidad'],
                    'stock_anterior' => $stockAnterior,
                    'stock_nuevo' => $stockNuevo,
                    'motivo' => 'Venta presencial #' . $venta->id_venta
                ]);
            }

            return $venta;

        }, 3);

        return redirect()
            ->route('ventas.show', $venta)
            ->with('success', 'Venta presencial registrada correctamente.');
    }


}
