<?php

namespace App\Actions;

use App\Models\Movimiento;
use App\Models\MovimientoDetalle;
use App\Support\CuotasMovimiento;
use Illuminate\Support\Facades\DB;

/**
 * Crea un movimiento y todas sus cuotas mensuales en una transacción.
 * Lo usan el formulario clásico (MovimientoController) y el componente
 * Livewire de copia (App\Livewire\Admin\Movimiento\Copiar).
 */
class CrearMovimiento
{
    /** Cuotas que se generan cuando el plazo es 0 (indefinido). */
    public const CUOTAS_INDEFINIDO = 24;

    /**
     * @param  array  $datos  Campos ya validados. Los períodos en formato Y-m-d.
     * @return int  id del movimiento creado
     */
    public function ejecutar(array $datos, int $userId): int
    {
        return DB::transaction(function () use ($datos, $userId) {
            $ahora = now();

            $movimientoId = Movimiento::insertGetId([
                'slug' => str_replace(" ", "-", $datos['descripcion']),
                'descripcion' => $datos['descripcion'],
                'estado_id' => $datos['estado_id'],
                'user_id' => $userId,
                'tipo_gasto_id' => $datos['tipo_gasto_id'],
                'categoria_gasto_id' => $datos['categoria_gasto_id'],
                'proveedor_id' => $datos['proveedor_id'],
                'medio_pago_id' => $datos['medio_pago_id'],
                'plazo' => $datos['plazo'],
                'periodo_inicio' => $datos['periodo_inicio'],
                'periodo_termino' => $datos['periodo_termino'] ?? null,
                'dia_vence' => $datos['dia_vence'],
                'total' => $datos['total'],
                'created_at' => $ahora,
                'updated_at' => $ahora,
                'fecha' => $datos['fecha'] ?? null,
                'referencia_externa' => $datos['referencia_externa'] ?? null,
            ]);

            $plazo = (int) $datos['plazo'];
            $montoCuota = ($plazo === 0) ? $datos['total'] : ceil($datos['total'] / $plazo);
            $cuotas = ($plazo === 0) ? self::CUOTAS_INDEFINIDO : $plazo;

            MovimientoDetalle::insert(
                CuotasMovimiento::filas($datos, $movimientoId, $userId, $cuotas, $montoCuota)
            );

            return $movimientoId;
        });
    }
}
