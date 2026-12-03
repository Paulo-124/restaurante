<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedido_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pedido_id')->constrained()->restrictOnDelete();
            $table->foreignId('producto_id')->constrained()->restrictOnDelete();

            $table->unsignedSmallInteger('cantidad');
            $table->decimal('precio_unitario', 8, 2);
            $table->string('observacion', 200)->nullable();

            $table->enum('estado', [
                'pendiente',
                'en_preparacion',
                'listo',
                'entregado',
                'cancelado'
            ])->default('pendiente');

            $table->timestamps();

            $table->index('pedido_id');
            $table->index(['estado', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedido_items');
    }
};