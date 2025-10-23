<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id('id_venta');
            $table->date('fecha');
            $table->unsignedBigInteger('id_cliente')->nullable();
            $table->decimal('total', 10, 2);
            $table->string('metodo_pago', 50)->nullable();
            $table->timestamps();

            // Relación con clientes
            $table->foreign('id_cliente')->references('id_cliente')->on('clientes')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
