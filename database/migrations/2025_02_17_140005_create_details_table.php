<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('details', function (Blueprint $table) {
            $table->id();
            $table->string('usuario');
            $table->string('sucursal');
            $table->string('caja');
            $table->dateTime('inicio');
            $table->dateTime('fecha');
            $table->dateTime('salida');
            $table->decimal('valor_inicial', 8, 2); // Corregido a decimal
            $table->decimal('valor_final', 8, 2);   // Corregido a decimal
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('details');
    }
};
