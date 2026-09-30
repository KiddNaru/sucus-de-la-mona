<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'mostrarLogin']) -> name('login');
Route::resource('productos', ProductoController::class) -> middleware('auth');

Route::get('/dashboard', function () {
    return view('dashboard');
}) -> middleware('auth') -> name('dashboard');

Route::get('/pedidos', function(){
    return view('pedidos.index');
}) -> middleware('auth') -> name('pedidos.index');

Route::get('/ventas', function(){
    return view('ventas.index');
}) -> middleware('auth') -> name('ventas.index');

Route::get('/reportes', function(){
    return view('reportes.index');
}) -> middleware('auth') -> name('reportes.index');

Route::get('/categorias', function(){
    return view('categorias.index');
}) -> middleware('auth') -> name('categorias.index');

Route::get('/usuarios', function(){
    return view('usuarios.index');
}) -> middleware('auth') -> name('usuarios.index');

Route::post('/login', [AuthController::class, 'iniciarSesion']) -> name('login.procesar');

Route::post('/logout', [AuthController::class, 'cerrarSesion']) -> middleware('auth') ->name('logout');
