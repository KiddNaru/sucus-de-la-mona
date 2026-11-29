<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\MovimientoStock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Pedido;
use Illuminate\Support\Facades\Validator;

class ProductoController extends Controller{


    private function consultarProductos()
    {
        return Producto::with('categoria')
            ->withSum([
                'detallesPedido as stock_reservado' => function ($consulta) {
                    $consulta->whereHas('pedido', function ($pedido) {
                        $pedido->whereIn('estado', Pedido::ESTADOS_RESERVA)
                            ->where('fecha_vencimiento', '>', now());
                    });
                }
            ], 'cantidad');
    }


    public function index(Request $request){

    $validator = Validator::make($request->all(), [
        'nombre' => 'nullable|string|max:100',
        'id_categoria' => 'nullable|integer|exists:categorias,id_categoria',
        'stock_min' => 'nullable|integer|min:0|max:65535',
        'stock_max' => 'nullable|integer|min:0|max:65535'
    ], [
        'nombre.max' => 'El nombre no puede superar los 100 caracteres.',
        'id_categoria.exists' => 'La categoría seleccionada no existe.',
        'stock_min.integer' => 'El stock mínimo debe ser un número entero.',
        'stock_min.min' => 'El stock mínimo no puede ser negativo.',
        'stock_min.max' => 'El stock mínimo no puede superar las 65535 unidades.',
        'stock_max.integer' => 'El stock máximo debe ser un número entero.',
        'stock_max.min' => 'El stock máximo no puede ser negativo.',
        'stock_max.max' => 'El stock máximo no puede superar las 65535 unidades.'
    ]);

    if ($validator->fails()) {
        return redirect()
            ->route('productos.index')
            ->withErrors($validator);
    }

    if (
        $request->filled('stock_min') &&
        $request->filled('stock_max') &&
        (int) $request->stock_min > (int) $request->stock_max
    ) {
        return redirect()
            ->route('productos.index')
            ->withErrors([
                'stock_max' => 'El stock máximo no puede ser inferior al mínimo.'
            ]);
    }


        $consulta = $this->consultarProductos();

        if ($request->filled('nombre')){
            $consulta->where('nombre', 'like', '%' . $request->nombre . '%');
        }

        if ($request->filled('id_categoria')){
            $consulta->where('id_categoria', $request->id_categoria);
        }

        if ($request->filled('stock_min')){
            $consulta->where('stock', '>=', $request->stock_min);
        }

        if ($request->filled('stock_max')){
            $consulta->where('stock','<=', $request->stock_max);
        }

        $productos = $consulta->get();

        $categorias = Categoria::orderBy('nombre')->get();

        return view('productos.index', compact('productos', 'categorias'));
    }


    public function create(){
        $categorias = Categoria::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('productos.create', compact('categorias'));
    }

    
    public function store(Request $request){
        $datos = $request->validate([
            'id_categoria' => ['required','integer',Rule::exists('categorias', 'id_categoria')->where('activo', true)],
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'precio' => 'required|integer|min:0|max:2147483647',
            'stock' => 'required|integer|min:0|max:65535',
            'activo' => 'nullable|boolean',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        $datos['activo'] = $request->boolean('activo');

        $rutaImagen = null;

        if ($request->hasFile('imagen')) {
            $rutaImagen = $request->file('imagen')->store('productos', 'public');

            $datos['imagen'] = $rutaImagen;
        }

        try {
            DB::transaction(function () use ($datos) {

                $producto = Producto::create($datos);

                if ($producto->stock > 0) {
                    MovimientoStock::create([
                        'id_producto' => $producto->id_producto,
                        'id_usuario' => Auth::id(),
                        'tipo' => 'entrada',
                        'cantidad' => $producto->stock,
                        'stock_anterior' => 0,
                        'stock_nuevo' => $producto->stock,
                        'motivo' => 'Stock inicial del producto'
                    ]);
                }

            });

        } catch (\Throwable $e) {

            if ($rutaImagen) {
                Storage::disk('public')->delete($rutaImagen);
            }

            throw $e;
        }

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }



    public function show(Producto $producto)
    {
        $producto = $this->consultarProductos()
            ->where('id_producto', $producto->id_producto)
            ->firstOrFail();

        return view('productos.show', compact('producto'));
    }


    public function edit(Producto $producto){
        $categorias = Categoria::where('activo', true)
            ->orWhere('id_categoria', $producto->id_categoria)
            ->orderBy('nombre')
            ->get();

        return view('productos.edit', compact('producto', 'categorias'));
    }


    public function update(Request $request, Producto $producto){
        $datos = $request->validate([
        'id_categoria' => ['required','integer',
            Rule::exists('categorias', 'id_categoria')
                ->where(function ($consulta) use ($producto) {
                    $consulta->where('activo', true)
                        ->orWhere('id_categoria', $producto->id_categoria);
                })
        ],
        'nombre' => 'required|string|max:100',
        'descripcion' => 'nullable|string|max:255',
        'precio' => 'required|integer|min:0|max:2147483647',
        'activo' => 'nullable|boolean',
        'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120'
        ]);

        $datos['activo'] = $request->boolean('activo');

        $imagenAnterior = $producto->imagen;

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')
                ->store('productos', 'public');
        }

        $producto->update($datos);

        if ($request->hasFile('imagen') && $imagenAnterior) {
            Storage::disk('public')->delete($imagenAnterior);
        }

        return redirect()
            ->route('productos.show', $producto->id_producto)
            ->with('success', 'Producto actualizado correctamente.');

    }


    public function destroy(Producto $producto){
        $producto->activo = false;
        $producto->save();

        return redirect() -> route('productos.index') -> with('success', 'Producto desactivado correctamente');
    }
}
