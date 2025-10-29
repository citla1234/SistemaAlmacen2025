<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('entradas', function (Blueprint $table) {
            // Agregar campo QR si lo quieres usar independiente del código de barras
            if (!Schema::hasColumn('entradas', 'codigo_qr')) {
                $table->string('codigo_qr')->nullable()->after('codigo_barras');
            }

            // Hora de entrada
            if (!Schema::hasColumn('entradas', 'hora_entrada')) {
                $table->time('hora_entrada')->nullable()->after('fecha_entrada');
            }

            // Campos de salida
            if (!Schema::hasColumn('entradas', 'fecha_salida')) {
                $table->date('fecha_salida')->nullable()->after('hora_entrada');
            }

            if (!Schema::hasColumn('entradas', 'hora_salida')) {
                $table->time('hora_salida')->nullable()->after('fecha_salida');
            }

            // Tipo de movimiento (entrada/salida)
            if (!Schema::hasColumn('entradas', 'tipo_movimiento')) {
                $table->enum('tipo_movimiento', ['entrada', 'salida'])->default('entrada')->after('hora_salida');
            }

            // Estado del registro
            if (!Schema::hasColumn('entradas', 'estado')) {
                $table->enum('estado', ['en_almacen', 'fuera'])->default('en_almacen')->after('tipo_movimiento');
            }
        });
    }

    public function down(): void
    {
        Schema::table('entradas', function (Blueprint $table) {
            $columns = [
                'codigo_qr',
                'hora_entrada',
                'fecha_salida',
                'hora_salida',
                'tipo_movimiento',
                'estado',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('entradas', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
