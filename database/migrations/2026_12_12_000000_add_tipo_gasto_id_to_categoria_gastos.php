<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Jerarquía de dos niveles: tipo de gasto (padre) → categoría (hija).
 *
 * La columna queda NULL-able para no romper categorías existentes; las que
 * ya se usaron en gastos se asignan al tipo con el que más se usaron.
 * Las que queden sin tipo siguen disponibles para cualquier tipo hasta que
 * el usuario les asigne uno.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('categoria_gastos', 'tipo_gasto_id')) {
            Schema::table('categoria_gastos', function (Blueprint $table) {
                $table->foreignId('tipo_gasto_id')->nullable()
                    ->constrained('tipo_gastos')
                    ->restrictOnUpdate()->restrictOnDelete();
                $table->index(['user_id', 'tipo_gasto_id'], 'categoria_gastos_user_tipo_index');
            });
        }

        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        // Tipo más usado por cada categoría (desempate: el uso más reciente),
        // siempre que el tipo sea del mismo usuario que la categoría.
        DB::statement(<<<'SQL'
            UPDATE categoria_gastos AS c
            SET tipo_gasto_id = x.tipo_gasto_id
            FROM (
                SELECT DISTINCT ON (m.categoria_gasto_id)
                       m.categoria_gasto_id, m.tipo_gasto_id
                FROM movimientos m
                WHERE m.categoria_gasto_id IS NOT NULL
                  AND m.tipo_gasto_id IS NOT NULL
                GROUP BY m.categoria_gasto_id, m.tipo_gasto_id
                ORDER BY m.categoria_gasto_id, COUNT(*) DESC, MAX(m.id) DESC
            ) AS x
            JOIN tipo_gastos t ON t.id = x.tipo_gasto_id
            WHERE c.id = x.categoria_gasto_id
              AND c.tipo_gasto_id IS NULL
              AND t.user_id = c.user_id
        SQL);
    }

    public function down(): void
    {
        Schema::table('categoria_gastos', function (Blueprint $table) {
            $table->dropIndex('categoria_gastos_user_tipo_index');
            $table->dropConstrainedForeignId('tipo_gasto_id');
        });
    }
};
