<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('rol_id')->after('id')->default(3)->constrained('roles');
            $table->string('telefono', 20)->nullable()->after('email');
            $table->string('direccion')->nullable()->after('telefono');
            $table->string('foto_perfil')->nullable()->after('direccion');
            $table->boolean('activo')->default(true)->after('foto_perfil');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['rol_id']);
            $table->dropColumn(['rol_id', 'telefono', 'direccion', 'foto_perfil', 'activo']);
        });
    }
};
