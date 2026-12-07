<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Índices para las consultas más frecuentes (períodos, proyección, resúmenes
 * mensuales, listados por usuario). Usa IF NOT EXISTS para poder ejecutarse
 * aunque algún índice ya exista en la base de producción.
 *
 * Solo PostgreSQL. En tablas grandes en producción conviene crearlos
 * a mano con CREATE INDEX CONCURRENTLY para no bloquear escrituras.
 */
return new class extends Migration
{
    private array $indices = [
        'md_user_periodo_estado_idx' => 'movimiento_detalles (user_id, periodo, estado_id)',
        'md_movimiento_idx'          => 'movimiento_detalles (movimiento_id)',
        'mov_user_estado_idx'        => 'movimientos (user_id, estado_id)',
        'ing_user_periodo_idx'       => 'ingresos (user_id, periodo_inicio)',
        'ua_invitado_idx'            => 'user_accesos (user_invitado_id)',
        'saldos_user_fecha_idx'      => 'saldos (user_id, fecha)',
        'compra_det_compra_idx'      => 'compra_detalles (compra_id)',
        'tipo_gastos_user_idx'       => 'tipo_gastos (user_id)',
        'categoria_gastos_user_idx'  => 'categoria_gastos (user_id)',
        'proveedores_user_idx'       => 'proveedores (user_id)',
        'medio_pagos_user_idx'       => 'medio_pagos (user_id)',
        'tipo_ingresos_user_idx'     => 'tipo_ingresos (user_id)',
    ];

    public function up(): void
    {
        foreach ($this->indices as $nombre => $definicion) {
            DB::statement("CREATE INDEX IF NOT EXISTS {$nombre} ON {$definicion}");
        }
    }

    public function down(): void
    {
        foreach (array_keys($this->indices) as $nombre) {
            DB::statement("DROP INDEX IF EXISTS {$nombre}");
        }
    }
};
