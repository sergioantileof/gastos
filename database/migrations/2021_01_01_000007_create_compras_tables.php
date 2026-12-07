<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Productos, compras y detalle de compras.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('descripcion', 70);
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnUpdate()->restrictOnDelete();
            $table->foreignId('proveedor_id')->constrained('proveedores')->restrictOnUpdate()->restrictOnDelete();
            $table->double('precio');
            $table->unsignedBigInteger('estado_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->double('total')->nullable()->default(0);
            $table->foreignId('proveedor_id')->constrained('proveedores')->restrictOnUpdate()->restrictOnDelete();
            $table->unsignedBigInteger('estado_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('compra_detalles', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->foreignId('compra_id')->constrained('compras')->restrictOnUpdate()->restrictOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnUpdate()->restrictOnDelete();
            $table->bigInteger('cantidad');
            $table->double('precio');
            $table->double('total');
            $table->unsignedBigInteger('estado_id');
            $table->foreignId('user_id')->constrained('users')->restrictOnUpdate()->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compra_detalles');
        Schema::dropIfExists('compras');
        Schema::dropIfExists('productos');
    }
};
