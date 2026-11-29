
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Http\Middleware\VerificarUsuarioActivo;
use App\Http\Middleware\VerificarRol;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([
            'activo' => VerificarUsuarioActivo::class,
            'rol' => VerificarRol::class
        ]);

        $middleware->trimStrings(except: [
            'contrasenna',
            'contrasenna_confirmation'
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->dontFlash([
            'contrasenna',
            'contrasenna_confirmation'
        ]);

        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

    })->create();
