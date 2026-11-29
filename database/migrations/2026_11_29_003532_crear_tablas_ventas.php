<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->mediumIncrements('id_venta');

            $table->unsignedSmallInteger('id_usuario');
            $table->unsignedMediumInteger('id_pedido')->nullable()->unique();

            $table->dateTime('fecha_venta')->useCurrent();
            $table->unsignedInteger('total');

            $table->foreign('id_usuario')
                ->references('id_usuario')
                ->on('usuarios');

            $table->foreign('id_pedido')
                ->references('id_pedido')
                ->on('pedidos');

            $table->index('fecha_venta');
        });

        Schema::create('detalle_venta', function (Blueprint $table) {
            $table->mediumIncrements('id_detalle_venta');

            $table->unsignedMediumInteger('id_venta');
            $table->unsignedSmallInteger('id_producto');

            $table->unsignedSmallInteger('cantidad');
            $table->unsignedInteger('precio_unitario');
            $table->unsignedInteger('subtotal');

            $table->foreign('id_venta')
                ->references('id_venta')
                ->on('ventas');

            $table->foreign('id_producto')
                ->references('id_producto')
                ->on('productos');

            $table->unique(['id_venta', 'id_producto']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_venta');
        Schema::dropIfExists('ventas');
    }
};
