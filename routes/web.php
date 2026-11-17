
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MovimientoStockController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\UsuarioController;


// ==========================================
// RUTAS PUBLICAS Y AUTENTIUCASION
// ==========================================

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'mostrarLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'iniciarSesion'])
    ->name('login.procesar');

Route::post('/logout', [AuthController::class, 'cerrarSesion'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// RUTAS INTERNAS
// ==========================================

Route::middleware(['auth', 'activo'])->group(function () {

    // ======================================
    // ADMINISTRADOR Y TRABAJADOR
    // ======================================

    Route::middleware('rol:Administrador,Trabajador')->group(function () {

        // Dashboard
        Route::get('/dashboard', function () {
            return view('dashboard');
        })->name('dashboard');

        // Pedidos
        Route::get('/pedidos', function () {
            return view('pedidos.index');
        })->name('pedidos.index');

        // Ventas
        Route::get('/ventas', function () {
            return view('ventas.index');
        })->name('ventas.index');

    });


    // ======================================
    // SOLO ADMINISTRADOR
    // ======================================

    Route::middleware('rol:Administrador')->group(function () {

        // Productos: registrar, editar y desactivar
        Route::resource('productos', ProductoController::class)
            ->except(['index', 'show']);

        // Categorias
        Route::resource('categorias', CategoriaController::class)
            ->except(['show', 'destroy']);

        Route::patch(
            '/categorias/{categoria}/estado',
            [CategoriaController::class, 'cambiarEstado']
        )->name('categorias.estado');

        // Usuarios
        Route::resource('usuarios', UsuarioController::class)
            ->except(['show', 'destroy']);

        Route::patch(
            '/usuarios/{usuario}/estado',
            [UsuarioController::class, 'cambiarEstado']
        )->name('usuarios.estado');

        // Movimientos de stock
        Route::get('/stock', [MovimientoStockController::class, 'index'])
            ->name('stock.index');

        Route::post('/stock', [MovimientoStockController::class, 'store'])
            ->name('stock.store');

        // Reportes
        Route::get('/reportes', function () {
            return view('reportes.index');
        })->name('reportes.index');

    });


    // ======================================
    // CONSULTA DE PRODUCTOS
    // Administrador y Trabajador
    // ======================================

    Route::middleware('rol:Administrador,Trabajador')->group(function () {

        Route::resource('productos', ProductoController::class)
            ->only(['index', 'show']);

    });

});
