<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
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
            if (Schema::hasColumn('productos', 'disponible')) {
                $table->dropColumn('disponible');
            }
            if (Schema::hasColumn('productos', 'destacado')) {
                $table->dropColumn('destacado');
            }
        });
    }
};