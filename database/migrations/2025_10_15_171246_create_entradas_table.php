<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entradas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_barras', 100); 
            $table->string('item_id', 100);
            $table->string('descripcion');
            $table->string('lote', 100);
            $table->date('caducidad');
            $table->integer('cantidad')->default(1);
            $table->date('fecha_entrada');
            $table->time('hora_entrada');
            $table->string('destino')->default('Almacén A');
            $table->string('catalogo')->default('Amarilla 1.5%'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entradas');
    }
};
