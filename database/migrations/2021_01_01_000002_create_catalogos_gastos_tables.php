<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Catálogos por usuario: categorías y tipos de gasto, medios de pago, proveedores, tipos de ingreso, instituciones y categorías de productos.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categoria_gastos', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('descripcion', 40);
            $table->unsignedBigInteger('estado_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('tipo_gastos', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('descripcion', 40);
            $table->unsignedBigInteger('estado_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('medio_pagos', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('descripcion', 40);
            $table->unsignedBigInteger('estado_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('proveedores', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('descripcion', 40);
            $table->unsignedBigInteger('estado_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('tipo_ingresos', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('descripcion', 40);
            $table->unsignedBigInteger('estado_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('instituciones', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('descripcion', 70);
            $table->unsignedBigInteger('estado_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('descripcion', 70);
            $table->unsignedBigInteger('estado_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categorias');
        Schema::dropIfExists('instituciones');
        Schema::dropIfExists('tipo_ingresos');
        Schema::dropIfExists('proveedores');
        Schema::dropIfExists('medio_pagos');
        Schema::dropIfExists('tipo_gastos');
        Schema::dropIfExists('categoria_gastos');
    }
};
