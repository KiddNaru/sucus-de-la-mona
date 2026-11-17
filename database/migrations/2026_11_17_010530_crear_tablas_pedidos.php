<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla de clientes
        Schema::create('clientes', function (Blueprint $table) {
            $table->mediumIncrements('id_cliente');

            $table->string('nombre', 100);
            $table->string('telefono', 20);
            $table->string('correo', 150)->nullable();
        });

        // Tabla de pedidos
        Schema::create('pedidos', function (Blueprint $table) {
            $table->mediumIncrements('id_pedido');

            $table->unsignedMediumInteger('id_cliente');
            $table->unsignedSmallInteger('id_usuario_responsable')->nullable();

            $table->string('codigo_pedido', 20)->unique();

            $table->dateTime('fecha_creacion')->useCurrent();
            $table->dateTime('fecha_vencimiento');

            $table->string('estado', 20)->default('pendiente');
            $table->unsignedInteger('total')->default(0);

            $table->foreign('id_cliente')
                ->references('id_cliente')
                ->on('clientes');

            $table->foreign('id_usuario_responsable')
                ->references('id_usuario')
                ->on('usuarios');

            $table->index(['estado', 'fecha_vencimiento']);
        });

        // Tabla de detalle del pedido
        Schema::create('detalle_pedido', function (Blueprint $table) {
            $table->mediumIncrements('id_detalle_pedido');

            $table->unsignedMediumInteger('id_pedido');
            $table->unsignedSmallInteger('id_producto');

            $table->unsignedSmallInteger('cantidad');

            $table->unsignedInteger('precio_unitario');
            $table->unsignedInteger('subtotal');

            $table->foreign('id_pedido')
                ->references('id_pedido')
                ->on('pedidos');

            $table->foreign('id_producto')
                ->references('id_producto')
                ->on('productos');

            $table->unique(['id_pedido', 'id_producto']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_pedido');
        Schema::dropIfExists('pedidos');
        Schema::dropIfExists('clientes');
    }
};
