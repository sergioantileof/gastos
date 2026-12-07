<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Movimientos (gastos) y su cabecera.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('descripcion', 70);
            $table->unsignedBigInteger('estado_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->foreignId('tipo_gasto_id')->constrained('tipo_gastos')->restrictOnUpdate()->restrictOnDelete();
            $table->foreignId('categoria_gasto_id')->constrained('categoria_gastos')->restrictOnUpdate()->restrictOnDelete();
            $table->foreignId('proveedor_id')->constrained('proveedores')->restrictOnUpdate()->restrictOnDelete();
            $table->foreignId('medio_pago_id')->constrained('medio_pagos')->restrictOnUpdate()->restrictOnDelete();
            $table->bigInteger('plazo');
            $table->date('periodo_inicio');
            $table->date('periodo_termino')->nullable();
            $table->bigInteger('dia_vence');
            $table->double('total');
            $table->timestamps();
            $table->date('fecha')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};
