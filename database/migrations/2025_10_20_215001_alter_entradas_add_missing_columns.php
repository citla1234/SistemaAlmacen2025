<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('entradas', function (Blueprint $table) {
            if (!Schema::hasColumn('entradas', 'descripcion')) {
                $table->string('descripcion', 255)->nullable()->after('codigo_barras');
            }
            if (!Schema::hasColumn('entradas', 'gtin')) {
                $table->string('gtin', 50)->nullable()->after('descripcion');
            }
            if (!Schema::hasColumn('entradas', 'lote')) {
                $table->string('lote', 100)->nullable()->after('gtin');
            }
            if (!Schema::hasColumn('entradas', 'caducidad')) {
                $table->date('caducidad')->nullable()->after('lote');
            }
            if (!Schema::hasColumn('entradas', 'cantidad')) {
                $table->integer('cantidad')->default(1)->after('caducidad');
            }
            if (!Schema::hasColumn('entradas', 'catalogo')) {
                $table->string('catalogo', 100)->nullable()->after('cantidad');
            }
            if (!Schema::hasColumn('entradas', 'fecha_entrada')) {
                $table->dateTime('fecha_entrada')->nullable()->after('catalogo');
            }

            $table->index(['codigo_barras']);
            $table->index(['catalogo']);
            $table->index(['fecha_entrada']);
        });
    }

    public function down(): void
    {
        Schema::table('entradas', function (Blueprint $table) {
            // No borramos columnas por seguridad
        });
    }
};
