<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            // Agregar columnas si no existen (Schema::hasColumn funciona en SQLite)
            if (!Schema::hasColumn('productos', 'stock')) {
                $table->integer('stock')->default(0);
            }
            if (!Schema::hasColumn('productos', 'stock_minimo')) {
                $table->integer('stock_minimo')->default(5);
            }
            if (!Schema::hasColumn('productos', 'disponible')) {
                $table->boolean('disponible')->default(true);
            }
            if (!Schema::hasColumn('productos', 'destacado')) {
                $table->boolean('destacado')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $columns = ['stock', 'stock_minimo', 'disponible', 'destacado'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('productos', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};