<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::with('categoria')->get();

        return view('productos.index', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::all();

        return view('productos.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all()); // dd = Dump and Die, osea envia la informacion y luego mata la ejecucion, el all toma todos los atributos del objeto request

        $datos = $request->validate([

            'id_categoria' =>'required|exists:categorias,id_categoria',
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'precio' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'activo' => 'nullable|boolean',

        ]);

        $datos['activo'] = $request->has('activo');

        Producto::create($datos);

        return redirect() -> route('productos.index') -> with('success', 'Producto creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        $producto->load('categoria');

        return view('productos.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        $categorias = Categoria::all();

        return view('productos.edit', compact('producto', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        $datos = $request->validate([

            'id_categoria' =>'required|exists:categorias,id_categoria',
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:255',
            'precio' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'activo' => 'nullable|boolean',

        ]);

        $producto -> update($datos);

        return redirect() -> route('productos.show', $producto->id_producto) -> with('success', 'Producto actualizado correctamente');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        $producto->activo = false;
        $producto->save();

        return redirect() -> route('productos.index') -> with('success', 'Producto desactivado correctamente');
    }
}
