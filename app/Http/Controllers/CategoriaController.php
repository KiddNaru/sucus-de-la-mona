<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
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

        $categorias = Categoria::withCount('productos')
            ->orderBy('nombre')
            ->get();

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        $this->verificarAdministrador();

        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $this->verificarAdministrador();

        $datos = $request->validate([
            'nombre' => 'required|string|max:100|unique:categorias,nombre'
        ]);

        $datos['activo'] = true;

        Categoria::create($datos);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría registrada correctamente.');
    }

    public function edit(Categoria $categoria)
    {
        $this->verificarAdministrador();

        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $this->verificarAdministrador();

        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')
                    ->ignore($categoria->id_categoria, 'id_categoria')
            ]
        ]);

        $categoria->update($datos);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    public function cambiarEstado(Categoria $categoria)
    {
        $this->verificarAdministrador();

        $categoria->activo = !$categoria->activo;
        $categoria->save();

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Estado de la categoría actualizado correctamente.');
    }
}
