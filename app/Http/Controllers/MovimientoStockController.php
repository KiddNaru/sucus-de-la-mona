<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MovimientoStock;
use App\Models\Producto;
use App\Models\Rol;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class MovimientoStockController extends Controller
{
    private function verificarAdministrador(): void
    {
        $usuario = Auth::user();

        abort_unless(
            $usuario && Rol::where('id_rol', $usuario->id_rol)
                ->where('nombre', 'Administrador')
                ->exists(),
            403
        );
    }

    public function index()
    {
        $this->verificarAdministrador();

        $productos = Producto::where('activo', true)
            ->orderBy('nombre')
            ->get();

        $movimientos = MovimientoStock::with(['producto', 'usuario'])
            ->orderByDesc('id_movimiento')
            ->paginate(15);

        return view('stock.index', compact('productos', 'movimientos'));
    }

    public function store(Request $request)
    {
        $this->verificarAdministrador();

        $datos = $request->validate([
            'id_producto' => 'required|integer|exists:productos,id_producto',
            'tipo' => 'required|in:entrada,salida,ajuste',
            'cantidad' => 'required_if:tipo,entrada,salida|nullable|integer|min:1|max:65535',
            'stock_objetivo' => 'required_if:tipo,ajuste|nullable|integer|min:0|max:65535',
            'motivo' => 'required|string|max:255'
        ]);

        DB::transaction(function () use ($datos) {

            $producto = Producto::where('id_producto', $datos['id_producto'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$producto->activo) {
                throw ValidationException::withMessages([
                    'id_producto' => 'No se puede modificar un producto inactivo.'
                ]);
            }

            $stockAnterior = (int) $producto->stock;
            $tipo = $datos['tipo'];

            if ($tipo === 'entrada') {
                $stockNuevo = $stockAnterior + (int) $datos['cantidad'];

            } elseif ($tipo === 'salida') {
                $stockNuevo = $stockAnterior - (int) $datos['cantidad'];

            } else {
                $stockNuevo = (int) $datos['stock_objetivo'];
            }

            if ($stockNuevo < 0) {
                throw ValidationException::withMessages([
                    'cantidad' => 'No puedes retirar más unidades que las disponibles.'
                ]);
            }

            if ($stockNuevo > 65535) {
                throw ValidationException::withMessages([
                    'cantidad' => 'El stock supera el máximo permitido.'
                ]);
            }

            if ($stockNuevo === $stockAnterior) {
                throw ValidationException::withMessages([
                    'stock_objetivo' => 'El stock nuevo debe ser diferente al actual.'
                ]);
            }

            $stockReservado = DB::table('detalle_pedido')
                ->join('pedidos', 'pedidos.id_pedido', '=', 'detalle_pedido.id_pedido')
                ->where('detalle_pedido.id_producto', $producto->id_producto)
                ->whereIn('pedidos.estado', \App\Models\Pedido::ESTADOS_RESERVA)
                ->where('pedidos.fecha_vencimiento', '>', now())
                ->sum('detalle_pedido.cantidad');

            if ($stockNuevo < $stockAnterior && $stockNuevo < $stockReservado) {
                throw ValidationException::withMessages([
                    'cantidad' => 'No puedes reducir el stock por debajo de las '
                        . $stockReservado . ' unidades reservadas.'
                ]);
            }

            $cantidadMovimiento = abs($stockNuevo - $stockAnterior);

            $producto->stock = $stockNuevo;
            $producto->save();

            MovimientoStock::create([
                'id_producto' => $producto->id_producto,
                'id_usuario' => Auth::id(),
                'tipo' => $tipo,
                'cantidad' => $cantidadMovimiento,
                'stock_anterior' => $stockAnterior,
                'stock_nuevo' => $stockNuevo,
                'motivo' => $datos['motivo']
            ]);
        });

        return redirect()
            ->route('stock.index')
            ->with('success', 'Movimiento de stock registrado correctamente.');
    }
}