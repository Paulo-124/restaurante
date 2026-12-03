<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('autorizaciones', function (Blueprint $table) {
            $table->id();

            $table->enum('tipo', [
                'anulacion',
                'descuento',
                'modificacion_item'
            ]);

            $table->foreignId('solicitado_por')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('autorizado_por')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('motivo', 200);

            $table->foreignId('comprobante_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('pedido_item_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('autorizaciones');
    }
};