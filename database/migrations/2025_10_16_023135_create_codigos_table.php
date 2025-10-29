<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('codigos', function (Blueprint $table) {
            $table->id();
            // Código único que se imprime en QR/Barras
            $table->string('codigo', 100)->unique();
            // Catálogo: 'Amarilla 1.5%', 'Verde 2.25%', 'Roja 4.25%', 'Morada Icodextrina'
            $table->string('catalogo', 100);
            // Datos del producto (opcionales pero recomendados)
            $table->string('producto', 255)->nullable();
            $table->string('gtin', 50)->nullable();
            $table->string('lote', 100)->nullable();
            $table->date('caducidad')->nullable();
            // Cantidades (si aplican a la etiqueta)
            $table->integer('cajas')->nullable();
            $table->integer('bolsas_por_caja')->nullable();
            $table->integer('cantidad_total')->nullable();

            // Payload completo que va dentro del QR (JSON)
            $table->json('payload')->nullable();

            // Estado del código: activo, usado, anulado…
            $table->string('estado', 30)->default('activo');

            $table->timestamps();

            $table->index(['catalogo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('codigos');
    }
};
