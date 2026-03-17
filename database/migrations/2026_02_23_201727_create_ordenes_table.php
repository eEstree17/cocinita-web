<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ordenes', function (Blueprint $table) {
            $table->id();
            $table->string('folio', 20)->unique();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('mesa_id')->nullable()->constrained('mesas');
            $table->enum('tipo', ['local', 'domicilio', 'para_llevar'])->default('local');
            $table->enum('estado', ['pendiente', 'preparando', 'listo', 'entregado', 'cancelado'])->default('pendiente');
            $table->decimal('subtotal', 10, 2);
            $table->decimal('impuesto', 10, 2);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('total', 10, 2);
            $table->text('notas')->nullable();
            $table->string('direccion_entrega')->nullable();
            $table->timestamp('fecha_orden');
            $table->timestamp('fecha_entrega')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'estado', 'fecha_orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes');
    }
};