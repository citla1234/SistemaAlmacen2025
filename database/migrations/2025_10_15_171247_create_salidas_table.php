<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salidas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_barras', 100);
            $table->string('item_id', 100);
            $table->string('descripcion');
            $table->string('lote', 100);
            $table->date('caducidad');
            $table->integer('cantidad')->default(1);
            $table->date('fecha_salida');
            $table->time('hora_salida');
            $table->string('tipo_movimiento')->default('Salida');
            $table->string('estado')->default('completado');
            $table->string('destino')->default('Almacén A');
            $table->string('catalogo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salidas');
    }
};
