<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mesa_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->enum('estado', ['abierto', 'pagado', 'anulado'])->default('abierto');
            $table->timestamp('confirmado_en')->nullable();
            $table->timestamps();

            $table->index(['estado', 'confirmado_en']);
        });

        DB::statement("CREATE UNIQUE INDEX pedidos_una_abierta_por_mesa ON pedidos (mesa_id) WHERE estado = 'abierto'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};
