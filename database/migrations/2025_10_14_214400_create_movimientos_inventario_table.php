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
        // 🔹 Crear tabla movimientos_inventario
        Schema::create('movimientos_inventario', function (Blueprint $table) {
            $table->id('id_movimiento'); // ID autoincremental
            $table->unsignedBigInteger('id_producto');
            $table->enum('tipo', ['sumar', 'restar']); // tipo de movimiento
            $table->integer('cantidad'); // cantidad ajustada
            $table->text('descripcion')->nullable(); // descripción opcional
            $table->timestamp('fecha')->useCurrent(); // fecha del movimiento

            // 🔹 Foreign key hacia productos
            $table->foreign('id_producto')
                  ->references('id_producto')
                  ->on('productos')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos_inventario');
    }
};
