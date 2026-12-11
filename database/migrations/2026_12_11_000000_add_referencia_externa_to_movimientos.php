<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Referencia del sistema que originó el gasto (p. ej. "caprixo:factura:123"). Evita duplicar un gasto si la integración reintenta.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('movimientos', 'referencia_externa')) {
            return;
        }
        Schema::table('movimientos', function (Blueprint $table) {
            $table->string('referencia_externa', 80)->nullable();
            $table->unique(['user_id', 'referencia_externa'], 'movimientos_user_referencia_unique');
        });
    }

    public function down(): void
    {
        Schema::table('movimientos', function (Blueprint $table) {
            $table->dropUnique('movimientos_user_referencia_unique');
            $table->dropColumn('referencia_externa');
        });
    }
};
