<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('codigos_barras', function (Blueprint $table) {
            $table->id();

            // 🔹 Identificación principal
            $table->string('codigo_barras', 100)->unique();     // Código de barras único generado
            $table->string('item_id', 100)->nullable();          // ID del producto o referencia
            $table->string('descripcion');                       // Descripción del insumo
            $table->string('lote', 100);                         // Lote
            $table->date('caducidad');                           // Fecha de caducidad
            $table->integer('cantidad')->default(1);             // Cantidad de unidades o cajas
            $table->string('destino')->default('Almacén A');     // Área o almacén asignado

            // 🔹 Clasificación (tipo de solución)
            $table->string('catalogo', 100);                     // Ejemplo: Verde 2.25%, Roja 4.25%

            // 🔹 Metadatos
            $table->string('ruta_barras')->nullable();           // Ruta del PNG generado
            $table->timestamps();                                // created_at / updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('codigos_barras');
    }
};
