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
        Schema::create('productos', function (Blueprint $table) {
            $table->smallIncrements('id_producto');

            $table->unsignedTinyInteger('id_categoria');

            $table->string('nombre', 100);
            $table->string('descripcion', 255)->nullable();

            $table->integer('precio');

            $table->unsignedSmallInteger('stock')->default(0);

            $table->string('imagen', 255)->nullable();

            $table->boolean('activo')->default(true);

            $table->foreign('id_categoria')->references('id_categoria')->on('categorias');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
