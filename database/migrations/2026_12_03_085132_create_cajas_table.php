<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cajas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();

            $table->dateTime('abierta_en');
            $table->dateTime('cerrada_en')->nullable();

            $table->decimal('monto_inicial', 10, 2)->default(0);
            $table->decimal('monto_esperado', 10, 2)->nullable();
            $table->decimal('monto_contado', 10, 2)->nullable();

            $table->enum('estado', ['abierta', 'cerrada'])->default('abierta');

            $table->timestamps();
        });

        DB::statement("CREATE UNIQUE INDEX cajas_una_abierta_por_cajero ON cajas (user_id) WHERE estado = 'abierta'");
    }

    public function down(): void
    {
        Schema::dropIfExists('cajas');
    }
};