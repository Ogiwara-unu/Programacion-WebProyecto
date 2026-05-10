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
        Schema::create('compras', function (Blueprint $table) {
        $table->id('id_compra');
        $table->unsignedBigInteger('id_usuario');
        $table->unsignedBigInteger('id_vehiculo');
        $table->decimal('precio_final', 10, 2);
        $table->dateTime('fecha_compra')->useCurrent();
        $table->enum('estado', ['pendiente', 'pagado', 'cancelado'])->default('pendiente');
        $table->timestamps();

        $table->foreign('id_usuario')->references('id_usuario')->on('usuarios')->onDelete('cascade');
        $table->foreign('id_vehiculo')->references('id_vehiculo')->on('vehiculos')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};
