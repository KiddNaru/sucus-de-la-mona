<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\DetallePedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PedidoPublicoController extends Controller
{
    public function confirmar(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'telefono' => 'required|string|max:20',
            'correo' => 'required|email|max:150'
        ]);

        $datos['correo'] = strtolower(trim($datos['correo']));
        $datos['nombre'] = trim($datos['nombre']);
        $datos['telefono'] = trim($datos['telefono']);

        $carrito = session('carrito', []);

        if (empty($carrito)) {
            return redirect()
                ->route('carrito.index')
                ->withErrors([
                    'carrito' => 'No puedes confirmar un pedido vacío.'
                ]);
        }

        $ids = array_map('intval', array_keys($carrito));
        sort($ids);

        $pedido = DB::transaction(function () use ($datos, $carrito, $ids) {

            $productos = Producto::whereIn('id_producto', $ids)
                ->where('activo', true)
                ->whereHas('categoria', function ($consulta) {
                    $consulta->where('activo', true);
                })
                ->orderBy('id_producto')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_producto');

            if ($productos->count() !== count($ids)) {
                throw ValidationException::withMessages([
                    'carrito' => 'Uno o más productos ya no están disponibles.'
                ]);
            }

            $ahora = now();

            $reservas = DB::table('detalle_pedido')
                ->join('pedidos', 'pedidos.id_pedido', '=', 'detalle_pedido.id_pedido')
                ->select('detalle_pedido.id_producto')
                ->selectRaw('SUM(detalle_pedido.cantidad) AS reservado')
                ->whereIn('detalle_pedido.id_producto', $ids)
                ->whereIn('pedidos.estado', Pedido::ESTADOS_RESERVA)
                ->where('pedidos.fecha_vencimiento', '>', $ahora)
                ->groupBy('detalle_pedido.id_producto')
                ->pluck('reservado', 'id_producto');

            $detalles = [];
            $total = 0;

            foreach ($ids as $id) {
                $producto = $productos[$id];
                $cantidad = (int) $carrito[$id];

                if ($cantidad < 1 || $cantidad > 65535) {
                    throw ValidationException::withMessages([
                        'carrito' => 'Existe una cantidad inválida en el pedido.'
                    ]);
                }

                $reservado = (int) ($reservas[$id] ?? 0);
                $disponible = max(0, (int) $producto->stock - $reservado);

                if ($cantidad > $disponible) {
                    throw ValidationException::withMessages([
                        'carrito' => 'Stock insuficiente para ' . $producto->nombre .
                            '. Disponibles: ' . $disponible
                    ]);
                }

                $precio = (int) $producto->precio;
                $subtotal = $precio * $cantidad;

                $total += $subtotal;

                if ($subtotal > 4294967295 || $total > 4294967295) {
                    throw ValidationException::withMessages([
                        'carrito' => 'El importe del pedido supera el máximo permitido.'
                    ]);
                }

                $detalles[] = [
                    'id_producto' => $producto->id_producto,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                    'subtotal' => $subtotal
                ];
            }


            Cliente::upsert(
                [$datos],
                ['correo'],
                ['correo']
            );

            $cliente = Cliente::where('correo', $datos['correo'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                mb_strtolower($cliente->nombre) !== mb_strtolower($datos['nombre']) ||
                $cliente->telefono !== $datos['telefono']
            ) {
                throw ValidationException::withMessages([
                    'correo' => 'No fue posible utilizar los datos de contacto ingresados. '
                        . 'Verifica la información o comunícate con el negocio.'
                ]);
            }


            $codigo = 'PED-' . strtoupper(Str::random(12));

            $pedido = Pedido::create([
                'id_cliente' => $cliente->id_cliente,
                'id_usuario_responsable' => null,
                'codigo_pedido' => $codigo,
                'fecha_creacion' => $ahora,
                'fecha_vencimiento' => $ahora->copy()->addDays(7),
                'estado' => 'pendiente',
                'total' => $total
            ]);

            foreach ($detalles as $detalle) {
                $detalle['id_pedido'] = $pedido->id_pedido;

                DetallePedido::create($detalle);
            }

            return $pedido;
        });

        session()->forget('carrito');

        return redirect()
            ->route('pedido.confirmado', $pedido->codigo_pedido);
    }

    public function confirmado(string $codigo)
    {
        $pedido = Pedido::with(['cliente', 'detalles.producto'])
            ->where('codigo_pedido', $codigo)
            ->firstOrFail();

        return view('pedidos_publicos.confirmado', compact('pedido'));
    }


    public function consultar(Request $request)
    {
        $request->validate([
            'codigo' => 'nullable|string|max:20'
        ]);

        $codigo = strtoupper(trim((string) $request->query('codigo', '')));

        $pedido = null;

        if ($codigo !== '') {
            $pedido = Pedido::with('detalles.producto')
                ->where('codigo_pedido', $codigo)
                ->first();
        }

        return response()
            ->view('pedidos_publicos.consultar', compact('pedido', 'codigo'))
            ->header('Cache-Control', 'no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }

}
