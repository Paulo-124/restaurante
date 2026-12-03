<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comprobantes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pedido_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('caja_id')->constrained()->restrictOnDelete();

            $table->enum('tipo', ['boleta', 'factura']);
            $table->char('serie', 4);
            $table->unsignedInteger('correlativo');

            $table->string('cliente_documento', 11)->nullable();
            $table->string('cliente_nombre', 120)->nullable();

            $table->decimal('subtotal', 10, 2);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('igv', 10, 2);
            $table->decimal('total', 10, 2);

            $table->enum('metodo_pago', [
                'efectivo',
                'tarjeta',
                'transferencia',
                'billetera_digital'
            ]);

            $table->enum('estado', ['emitido', 'anulado'])->default('emitido');

            $table->timestamps();

            $table->unique(['serie', 'correlativo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comprobantes');
    }
};