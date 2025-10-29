<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agregar índices a la tabla Kardex
     */
    public function up(): void
    {
        Schema::table('kardex', function (Blueprint $table) {
            // ✅ Índices actualizados según la nueva estructura
            if (Schema::hasColumn('kardex', 'tipo_movimiento')) {
                $table->index('tipo_movimiento');
            }
            if (Schema::hasColumn('kardex', 'catalogo')) {
                $table->index('catalogo');
            }
            if (Schema::hasColumn('kardex', 'fecha')) {
                $table->index('fecha');
            }
        });
    }

    /**
     * Revertir cambios
     */
    public function down(): void
    {
        Schema::table('kardex', function (Blueprint $table) {
            if (Schema::hasColumn('kardex', 'tipo_movimiento')) {
                $table->dropIndex(['tipo_movimiento']);
            }
            if (Schema::hasColumn('kardex', 'catalogo')) {
                $table->dropIndex(['catalogo']);
            }
            if (Schema::hasColumn('kardex', 'fecha')) {
                $table->dropIndex(['fecha']);
            }
        });
    }
};
