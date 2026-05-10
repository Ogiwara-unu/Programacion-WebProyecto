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
        Schema::create('imagenes_vehiculo', function (Blueprint $table) {
        $table->id('id_imagen');
        $table->unsignedBigInteger('id_vehiculo');
        $table->string('url_imagen', 255);
        $table->string('descripcion', 255)->nullable();
        $table->integer('orden')->default(0);
        $table->dateTime('fecha_subida')->useCurrent();
        $table->timestamps();

        $table->foreign('id_vehiculo')->references('id_vehiculo')->on('vehiculos')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('imagenes_vehiculo');
    }
};
