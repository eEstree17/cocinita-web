<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            if (!Schema::hasColumn('pedidos', 'metodo_pago')) {
                $table->string('metodo_pago')->nullable()->after('total');
            }
            if (!Schema::hasColumn('pedidos', 'estado_pago')) {
                $table->string('estado_pago')->default('pendiente')->after('metodo_pago');
            }
        });
    }

    public function down()
    {
        Schema::table('pedidos', function (Blueprint $table) {
            if (Schema::hasColumn('pedidos', 'metodo_pago')) {
                $table->dropColumn('metodo_pago');
            }
            if (Schema::hasColumn('pedidos', 'estado_pago')) {
                $table->dropColumn('estado_pago');
            }
        });
    }
};