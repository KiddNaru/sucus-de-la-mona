<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Models\Pedido;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('pedidos:vencer', function () {

    $cantidad = Pedido::whereIn('estado', Pedido::ESTADOS_RESERVA)
        ->where('fecha_vencimiento', '<=', now())
        ->update([
            'estado' => 'vencido'
        ]);

    $this->info("Pedidos actualizados a vencido: {$cantidad}");

});

Schedule::command('pedidos:vencer')->everyMinute();