<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('salidas', function (Blueprint $table) {
            if (!Schema::hasColumn('salidas', 'codigo_barras')) {
                $table->string('codigo_barras', 100)->nullable()->after('id');
            }
            if (!Schema::hasColumn('salidas', 'tarima')) {
                $table->unsignedBigInteger('tarima')->nullable()->after('codigo_barras');
            }
            if (!Schema::hasColumn('salidas', 'tipo')) {
                // En tu vista/controlador usas "tipo" para el catálogo
                $table->string('tipo', 100)->nullable()->after('tarima');
            }
            if (!Schema::hasColumn('salidas', 'lote')) {
                $table->string('lote', 100)->nullable()->after('tipo');
            }
            if (!Schema::hasColumn('salidas', 'caducidad')) {
                $table->string('caducidad', 50)->nullable()->after('lote'); // si prefieres date, cámbialo a ->date()
            }
            if (!Schema::hasColumn('salidas', 'cajas')) {
                $table->integer('cajas')->default(0)->after('caducidad');
            }
            if (!Schema::hasColumn('salidas', 'bolsas')) {
                $table->integer('bolsas')->default(0)->after('cajas');
            }
            if (!Schema::hasColumn('salidas', 'destino')) {
                $table->string('destino', 150)->nullable()->after('bolsas');
            }
            if (!Schema::hasColumn('salidas', 'fecha_salida')) {
                $table->dateTime('fecha_salida')->nullable()->after('destino');
            }

            $table->index(['codigo_barras']);
            $table->index(['tipo']);
            $table->index(['fecha_salida']);
        });
    }

    public function down(): void
    {
        Schema::table('salidas', function (Blueprint $table) {
            // No borramos columnas por seguridad
        });
    }
};
