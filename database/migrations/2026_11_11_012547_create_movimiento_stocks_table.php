<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('movimientos_stock', function (Blueprint $table){
            
            $table->mediumIncrements('id_movimiento');

            $table->unsignedSmallInteger('id_producto');
            $table->unsignedSmallInteger('id_usuario');

            $table->enum('tipo', ['entrada', 'salida', 'ajuste']);
            $table->unsignedSmallInteger('cantidad');

            $table->unsignedSmallInteger('stock_anterior');
            $table->unsignedSmallInteger('stock_nuevo');

            $table->string('motivo', 255);
            $table->timestamp('fecha_movimiento')->useCurrent();

            $table->foreign('id_producto')->references('id_producto')->on('productos');
            $table->foreign('id_usuario')->references('id_usuario')->on('usuarios');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos_stock');
    }
};
