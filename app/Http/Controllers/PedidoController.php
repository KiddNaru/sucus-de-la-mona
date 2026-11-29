<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Http\Controllers\PedidoController;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'codigo' => 'nullable|string|max:20',
            'cliente' => 'nullable|string|max:100',
            'estado' => 'nullable|in:' . implode(',', array_keys(Pedido::ESTADOS)),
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

        $consulta = Pedido::with(['cliente', 'responsable']);

        if ($request->filled('codigo')) {
            $consulta->where(
                'codigo_pedido',
                'like',
                '%' . $request->codigo . '%'
            );
        }

        if ($request->filled('cliente')) {
            $consulta->whereHas('cliente', function ($cliente) use ($request) {
                $cliente->where(
                    'nombre',
                    'like',
                    '%' . $request->cliente . '%'
                );
            });
        }

        if ($request->filled('estado')) {
            if ($request->estado === 'vencido') {
                $consulta->where(function ($pedido) {
                    $pedido->where('estado', 'vencido')
                        ->orWhere(function ($reserva) {
                            $reserva->whereIn('estado', Pedido::ESTADOS_RESERVA)
                                ->where('fecha_vencimiento', '<=', now());
                        });
                });
            } else {
                $consulta->where('estado', $request->estado);

                if (in_array($request->estado, Pedido::ESTADOS_RESERVA, true)) {
                    $consulta->where('fecha_vencimiento', '>', now());
                }
            }
        }


        if ($request->filled('desde')) {

            $desde = \Carbon\Carbon::parse(
                $request->desde,
                'America/Santiago'
            )->startOfDay()->setTimezone(config('app.timezone'));

            $consulta->where('fecha_creacion', '>=', $desde);
        }

        if ($request->filled('hasta')) {

            $hasta = \Carbon\Carbon::parse(
                $request->hasta,
                'America/Santiago'
            )->startOfDay()->addDay()->setTimezone(config('app.timezone'));

            $consulta->where('fecha_creacion', '<', $hasta);
        }


        $pedidos = $consulta
            ->orderByDesc('fecha_creacion')
            ->orderByDesc('id_pedido')
            ->paginate(15)
            ->withQueryString();

        return view('pedidos.index', compact('pedidos'));
    }

    public function show(Pedido $pedido)
    {
        $pedido->load([
            'cliente',
            'responsable',
            'detalles.producto'
        ]);

        return view('pedidos.show', compact('pedido'));
    }

    public function actualizarEstado(Request $request, Pedido $pedido)
    {
        $datos = $request->validate([
            'estado' => 'required|in:confirmado,en_preparacion,listo_para_retiro,cancelado'
        ]);

        DB::transaction(function () use ($datos, $pedido) {

            $pedidoActual = Pedido::where(
                'id_pedido',
                $pedido->id_pedido
            )->lockForUpdate()->firstOrFail();

            $estadoActual = $pedidoActual->estadoActual();
            $estadoNuevo = $datos['estado'];

            $transiciones = [
                'pendiente' => ['confirmado', 'cancelado'],
                'confirmado' => ['en_preparacion', 'cancelado'],
                'en_preparacion' => ['listo_para_retiro', 'cancelado'],
                'listo_para_retiro' => ['cancelado']
            ];

            if (!in_array(
                $estadoNuevo,
                $transiciones[$estadoActual] ?? [],
                true
            )) {
                throw ValidationException::withMessages([
                    'estado' => 'No se permite realizar este cambio de estado.'
                ]);
            }

            $pedidoActual->estado = $estadoNuevo;
            $pedidoActual->id_usuario_responsable = Auth::id();

            $pedidoActual->save();
        });

        return redirect()
            ->route('pedidos.show', $pedido)
            ->with('success', 'Estado del pedido actualizado correctamente.');
    }
}
