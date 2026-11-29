<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function mostrarLogin(){

        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function iniciarSesion(Request $request){

        $credenciales = $request ->validate([
            'correo' =>'required|email',
            'contrasenna' => 'required',
        ]);

        if (Auth::attempt([
            'correo' => $credenciales['correo'],
            'password' => $credenciales['contrasenna'],
            'activo' => 1
        ])) {

            $request->session()->regenerate();

            return redirect()->route('dashboard');

        }

        return back() -> withErrors([
            'correo' => 'El correo o la contraseña son incorrectos',
        ]) ->onlyInput('correo');
    }

    public function cerrarSesion(Request $request){
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

