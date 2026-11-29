<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use App\Models\Pedido;

class CatalogoController extends Controller
{
    private function consultarProductos()
    {
        return Producto::with('categoria')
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
            ], 'cantidad');
    }

    public function index(Request $request)
    {
        $request->validate([
            'nombre' => 'nullable|string|max:100',
            'id_categoria' => 'nullable|integer|exists:categorias,id_categoria'
        ]);

        $consulta = $this->consultarProductos();

        if ($request->filled('nombre')) {
            $consulta->where('nombre', 'like', '%' . $request->nombre . '%');
        }

        if ($request->filled('id_categoria')) {
            $consulta->where('id_categoria', $request->id_categoria);
        }

        $productos = $consulta->orderBy('nombre')
            ->paginate(12)
            ->withQueryString();

        $categorias = Categoria::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('catalogo.index', compact('productos', 'categorias'));
    }

    public function show(Producto $producto)
    {
        $producto = $this->consultarProductos()
            ->where('id_producto', $producto->id_producto)
            ->firstOrFail();

        return view('catalogo.show', compact('producto'));
    }
}
