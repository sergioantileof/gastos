<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Cuotas mensuales de cada movimiento, con el reparto entre hasta 5 usuarios.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimiento_detalles', function (Blueprint $table) {
            $table->id();
            $table->date('periodo');
            $table->double('total');
            $table->double('user1_porcentaje');
            $table->double('user1_monto');
            $table->double('user2_porcentaje')->nullable();
            $table->double('user2_monto')->nullable();
            $table->double('user3_porcentaje')->nullable();
            $table->double('user3_monto')->nullable();
            $table->double('user4_porcentaje')->nullable();
            $table->double('user4_monto')->nullable();
            $table->double('user5_porcentaje')->nullable();
            $table->double('user5_monto')->nullable();
            $table->foreignId('movimiento_id')->constrained('movimientos')->restrictOnUpdate()->restrictOnDelete();
            $table->unsignedBigInteger('estado_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->timestamps();
            $table->string('observacion')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimiento_detalles');
    }
};
