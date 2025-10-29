<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega el campo 'estado' a la tabla 'entradas'.
     */
    public function up(): void
    {
        Schema::table('entradas', function (Blueprint $table) {
            if (!Schema::hasColumn('entradas', 'estado')) {
                $table->enum('estado', ['en_almacen', 'fuera'])
                      ->default('en_almacen')
                      ->after('catalogo');
            }
        });
    }

    /**
     * Elimina el campo si se hace rollback.
     */
    public function down(): void
    {
        Schema::table('entradas', function (Blueprint $table) {
            if (Schema::hasColumn('entradas', 'estado')) {
                $table->dropColumn('estado');
            }
        });
    }
};
