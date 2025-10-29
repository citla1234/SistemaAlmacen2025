<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('codigos_generados', function (Blueprint $table) {
            $table->id();
            $table->string('catalogo');
            $table->string('descripcion');
            $table->string('codigo')->unique();
            $table->string('lote');
            $table->date('caducidad');
            $table->integer('cantidad')->default(1);
            $table->string('referencia')->nullable();
            $table->string('id_compra')->nullable();
            $table->string('factura')->nullable();
            $table->string('destino')->nullable();
            $table->string('motivo')->nullable();
            $table->string('contrato')->nullable();
            $table->string('remision')->nullable();
            $table->string('codigo_qr'); // ruta del archivo SVG
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('codigos_generados');
    }
};
