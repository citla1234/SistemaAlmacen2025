<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('entradas', function (Blueprint $table) {
            // Quita la restricción de único (si existe)
            $table->dropUnique(['codigo']);

            // Permite valores nulos y sin valor por defecto
            $table->string('codigo')->nullable()->default(null)->change();
        });
    }

    public function down(): void
    {
        Schema::table('entradas', function (Blueprint $table) {
            $table->string('codigo')->unique(false)->nullable(false)->change();
        });
    }
};
