<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UsuarioController extends Controller
{
    private function verificarAdministrador(): void{
        $usuario = Auth::user();

        abort_unless(
            $usuario && $usuario->activo &&
            Rol::where('id_rol', $usuario->id_rol)
                ->where('nombre', 'Administrador')
                ->exists(),
            403
        );
    }

    public function index(){
        $this->verificarAdministrador();

        $usuarios = Usuario::with('rol')
            ->orderBy('nombre')
            ->get();

        return view('usuarios.index', compact('usuarios'));
    }

    public function create(){
        $this->verificarAdministrador();

        $roles = Rol::orderBy('nombre')->get();

        return view('usuarios.create', compact('roles'));
    }

    public function store(Request $request){
        $this->verificarAdministrador();

        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => 'required|email|max:150|unique:usuarios,correo',
            'id_rol' => 'required|integer|exists:roles,id_rol',
            'contrasenna' => 'required|string|min:8|confirmed'
        ]);

        $datos['contrasenna'] = Hash::make($datos['contrasenna']);
        $datos['activo'] = true;

        Usuario::create($datos);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario registrado correctamente.');
    }

    public function edit(Usuario $usuario){
        $this->verificarAdministrador();

        $roles = Rol::orderBy('nombre')->get();

        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, Usuario $usuario){
        $this->verificarAdministrador();

        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'correo' => [
                'required',
                'email',
                'max:150',
                Rule::unique('usuarios', 'correo')
                    ->ignore($usuario->id_usuario, 'id_usuario')
            ],
            'id_rol' => 'required|integer|exists:roles,id_rol',
            'contrasenna' => 'nullable|string|min:8|confirmed'
        ]);

        if (
            (int) Auth::id() === (int) $usuario->id_usuario &&
            (int) $datos['id_rol'] !== (int) $usuario->id_rol
        ) {
            throw ValidationException::withMessages([
                'id_rol' => 'No puedes cambiar tu propio rol.'
            ]);
        }

        if (!empty($datos['contrasenna'])) {
            $datos['contrasenna'] = Hash::make($datos['contrasenna']);
        } else {
            unset($datos['contrasenna']);
        }

        $usuario->update($datos);

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function cambiarEstado(Usuario $usuario){
        $this->verificarAdministrador();

        if ((int) Auth::id() === (int) $usuario->id_usuario) {
            throw ValidationException::withMessages([
                'usuario' => 'No puedes desactivar tu propia cuenta.'
            ]);
        }

        $usuario->activo = !$usuario->activo;
        $usuario->save();

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'Estado del usuario actualizado.');
    }
}
