<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            // Primero, verificar qué columnas existen
            $columns = DB::select('DESCRIBE productos');
            $columnNames = array_column($columns, 'Field');
            
            // Buscar una columna después de la cual insertar
            $afterColumn = 'id'; // Por defecto después de id
            
            if (in_array('nombre', $columnNames)) {
                $afterColumn = 'nombre';
            } elseif (in_array('descripcion', $columnNames)) {
                $afterColumn = 'descripcion';
            }
            
            // Agregar columnas si no existen
            if (!Schema::hasColumn('productos', 'stock')) {
                $table->integer('stock')->default(0)->after($afterColumn);
            }
            if (!Schema::hasColumn('productos', 'stock_minimo')) {
                $table->integer('stock_minimo')->default(5)->after('stock');
            }
            if (!Schema::hasColumn('productos', 'disponible')) {
                $table->boolean('disponible')->default(true)->after('stock_minimo');
            }
            if (!Schema::hasColumn('productos', 'destacado')) {
                $table->boolean('destacado')->default(false)->after('disponible');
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