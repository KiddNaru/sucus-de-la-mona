
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MovimientoStockController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PedidoPublicoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InicioController;


// ==========================================
// RUTAS PUBLICAS Y AUTENTIUCASION
// ==========================================

Route::get('/', [InicioController::class, 'index'])
    ->name('inicio');

Route::get('/catalogo', [CatalogoController::class, 'index'])
    ->name('catalogo.index');

Route::get('/catalogo/{producto}', [CatalogoController::class, 'show'])
    ->name('catalogo.show');

Route::get('/carrito', [CarritoController::class, 'index'])
    ->name('carrito.index');

Route::post('/carrito/agregar', [CarritoController::class, 'agregar'])
    ->name('carrito.agregar');

Route::patch('/carrito/{producto}', [CarritoController::class, 'actualizar'])
    ->name('carrito.actualizar');

Route::delete('/carrito/{producto}', [CarritoController::class, 'eliminar'])
    ->name('carrito.eliminar');


Route::post('/pedido/confirmar', [PedidoPublicoController::class, 'confirmar'])
    ->name('pedido.confirmar');

Route::get('/pedido/confirmado/{codigo}', [PedidoPublicoController::class, 'confirmado'])
    ->name('pedido.confirmado');

Route::get('/login', [AuthController::class, 'mostrarLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'iniciarSesion'])
    ->middleware('throttle:30,1,login-')
    ->name('login.procesar');

Route::post('/logout', [AuthController::class, 'cerrarSesion'])
    ->middleware('auth')
    ->name('logout');

Route::get('/consultar-pedido', [PedidoPublicoController::class, 'consultar'])
    ->middleware('throttle:20,1')
    ->name('pedido.consultar');

// ==========================================
// RUTAS INTERNAS
// ==========================================

Route::middleware(['auth', 'activo'])->group(function () {

    // ======================================
    // ADMINISTRADOR Y TRABAJADOR
    // ======================================

    Route::middleware('rol:Administrador,Trabajador')->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Pedidos
        Route::get('/pedidos', [PedidoController::class, 'index'])
            ->name('pedidos.index');

        Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])
            ->name('pedidos.show');

        Route::patch('/pedidos/{pedido}/estado', [PedidoController::class, 'actualizarEstado'])
            ->name('pedidos.estado');

        // Ventas
        Route::get('/ventas', [VentaController::class, 'index'])
            ->name('ventas.index');

        Route::get('/ventas/create', [VentaController::class, 'create'])
            ->name('ventas.create');

        Route::post('/ventas', [VentaController::class, 'store'])
            ->name('ventas.store');

        Route::get('/ventas/{venta}', [VentaController::class, 'show'])
            ->name('ventas.show');

        Route::post('/pedidos/{pedido}/venta', [VentaController::class, 'registrarDesdePedido'])
            ->name('ventas.desdePedido');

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
        Route::get('/reportes', [ReporteController::class, 'index'])
            ->name('reportes.index');

    });


    // ======================================
    // CONSULTA DE PRODUCTOS
    // ======================================

    Route::middleware('rol:Administrador,Trabajador')->group(function () {

        Route::resource('productos', ProductoController::class)
            ->only(['index', 'show']);

    });


});
