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
        Schema::create('states', function (Blueprint $table) {
            $table->id();
            $table->string('clave_agee');
            $table->string('nombre_agee');
            $table->string('abreviacion');
            $table->integer('poblacion');
            $table->integer('poblacion_masculina');
            $table->integer('poblacion_femenina');
            $table->integer('viviendas_habitadas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('states');
    }
};
