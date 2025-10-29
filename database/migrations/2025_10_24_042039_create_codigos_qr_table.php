<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('codigos_qr', function (Blueprint $table) {
            $table->id();

            // 🔹 Identificación del producto
            $table->string('codigo_barras', 100)->unique();    // Código de barras generado
            $table->string('item_id', 100);                    // Identificador o código interno
            $table->string('descripcion');                     // Nombre o tipo de solución
            $table->string('lote', 100);                       // Lote de fabricación
            $table->date('caducidad');                         // Fecha de caducidad

            // 🔹 Datos de movimiento (igual que ENTRADAS/SALIDAS)
            $table->integer('cantidad')->default(0);           // Número de cajas o unidades
            $table->date('fecha_entrada')->nullable();         // Fecha de entrada
            $table->time('hora_entrada')->nullable();          // Hora de entrada
            $table->date('fecha_salida')->nullable();          // Fecha de salida
            $table->time('hora_salida')->nullable();           // Hora de salida
            $table->string('destino')->default('Almacén Central');  // Destino
            $table->enum('catalogo', [
                'Amarilla 1.5%',
                'Verde 2.5%',
                'Roja 4.25%',
                'Morada Icodextrina'
            ]);

            // 🔹 Estado del movimiento
            $table->enum('tipo_movimiento', ['entrada', 'salida'])->default('entrada');
            $table->enum('estado', ['en_almacen', 'fuera'])->default('en_almacen');

            // 🔹 Códigos generados
            $table->string('codigo_qr')->nullable();           // Ruta del QR generado
            $table->string('codigo_barras_img')->nullable();   // Ruta de la imagen del código de barras

            // 🔹 Campos de control
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('codigos_qr');
    }
};
