<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('entradas', function (Blueprint $table) {
            // Solo agregar el campo si no existe
            if (!Schema::hasColumn('entradas', 'codigo')) {
                $table->string('codigo', 100)->nullable()->after('descripcion');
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
