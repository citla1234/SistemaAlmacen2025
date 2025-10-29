<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalogos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_barras', 100)->unique();  
            $table->string('item_id', 100)->nullable();       
            $table->string('descripcion', 255)->nullable();
            $table->string('gtin', 50)->nullable();          
            $table->string('lote', 100)->nullable();
            $table->date('caducidad')->nullable();
            $table->integer('cantidad')->default(0);          
            $table->string('destino', 150)->nullable();       
            $table->enum('catalogo', ['amarilla', 'verde', 'roja', 'morada'])
                  ->default('amarilla')
                  ->comment('1.5% Amarilla, 2.5% Verde, 4.25% Roja, Morada Icodextrina');
            $table->integer('existencias')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalogos');
    }
};
