<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{
    public function mostrarLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function iniciarSesion(Request $request)
    {
        $credenciales = $request->validate([
            'correo' => 'required|string|email|max:150',
            'contrasenna' => 'required|string'
        ]);

        $correo = strtolower(trim($credenciales['correo']));

        $clave = 'login:' . hash(
            'sha256',
            $correo . '|' . $request->ip()
        );

        if (RateLimiter::tooManyAttempts($clave, 5)) {

            $segundos = RateLimiter::availableIn($clave);

            return back()->withErrors([
                'correo' => 'Demasiados intentos fallidos. '
                    . 'Intenta nuevamente en ' . $segundos . ' segundos.'
            ])->onlyInput('correo');
        }

        if (Auth::attempt([
            'correo' => $correo,
            'password' => $credenciales['contrasenna'],
            'activo' => 1
        ])) {

            RateLimiter::clear($clave);

            $request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        RateLimiter::hit($clave, 60);

        return back()->withErrors([
            'correo' => 'El correo o la contraseña son incorrectos.'
        ])->onlyInput('correo');
    }

    public function cerrarSesion(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
