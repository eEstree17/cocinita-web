<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            // Agregar columnas faltantes una por una (verificando que no existan)
            
            if (!Schema::hasColumn('productos', 'codigo')) {
                $table->string('codigo', 50)->nullable()->after('id');
            }
            
            if (!Schema::hasColumn('productos', 'nombre')) {
                $table->string('nombre', 150)->after('codigo');
            }
            
            if (!Schema::hasColumn('productos', 'slug')) {
                $table->string('slug', 170)->unique()->nullable()->after('nombre');
            }
            
            if (!Schema::hasColumn('productos', 'descripcion')) {
                $table->text('descripcion')->after('slug');
            }
            
            if (!Schema::hasColumn('productos', 'precio')) {
                $table->decimal('precio', 10, 2)->default(0)->after('descripcion');
            }
            
            if (!Schema::hasColumn('productos', 'costo')) {
                $table->decimal('costo', 10, 2)->nullable()->after('precio');
            }
            
            if (!Schema::hasColumn('productos', 'categoria_id')) {
                $table->foreignId('categoria_id')->nullable()->constrained()->after('costo');
            }
            
            if (!Schema::hasColumn('productos', 'proveedor_id')) {
                $table->foreignId('proveedor_id')->nullable()->constrained('proveedors')->after('categoria_id');
            }
            
            if (!Schema::hasColumn('productos', 'imagen_principal')) {
                $table->string('imagen_principal')->nullable()->after('proveedor_id');
            }
            
            if (!Schema::hasColumn('productos', 'imagenes_adicionales')) {
                $table->json('imagenes_adicionales')->nullable()->after('imagen_principal');
            }
            
            if (!Schema::hasColumn('productos', 'ingredientes')) {
                $table->json('ingredientes')->nullable()->after('imagenes_adicionales');
            }
            
            if (!Schema::hasColumn('productos', 'alergenos')) {
                $table->json('alergenos')->nullable()->after('ingredientes');
            }
            
            if (!Schema::hasColumn('productos', 'tiempo_preparacion')) {
                $table->integer('tiempo_preparacion')->nullable()->after('alergenos');
            }
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn([
                'codigo',
                'nombre',
                'slug',
                'descripcion',
                'precio',
                'costo',
                'categoria_id',
                'proveedor_id',
                'imagen_principal',
                'imagenes_adicionales',
                'ingredientes',
                'alergenos',
                'tiempo_preparacion',
            ]);
        });
    }
};