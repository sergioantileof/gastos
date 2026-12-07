<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ingresos mensuales. En la base actual esta tabla no tiene claves foráneas; se mantiene igual.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingresos', function (Blueprint $table) {
            $table->id();
            $table->string('slug');
            $table->string('descripcion', 70);
            $table->unsignedBigInteger('estado_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('tipo_ingreso_id');
            $table->unsignedBigInteger('proveedor_id');
            $table->date('periodo_inicio');
            $table->double('total');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingresos');
    }
};
