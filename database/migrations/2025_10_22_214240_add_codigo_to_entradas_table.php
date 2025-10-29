<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('entradas', function (Blueprint $table) {
            // Agregamos el campo 'codigo' si no existe
            if (!Schema::hasColumn('entradas', 'codigo')) {
                $table->string('codigo')->unique()->after('id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('entradas', function (Blueprint $table) {
            if (Schema::hasColumn('entradas', 'codigo')) {
                $table->dropColumn('codigo');
            }
        });
    }
};
