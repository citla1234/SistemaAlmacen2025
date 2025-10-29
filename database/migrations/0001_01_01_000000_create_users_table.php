<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crear la tabla 'users'
     */
    public function up(): void
    {
        // Si la tabla ya existe, no la crea otra vez
        if (Schema::hasTable('users')) return;

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('rol')->default('Administrador');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Eliminar la tabla 'users' si existe
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
