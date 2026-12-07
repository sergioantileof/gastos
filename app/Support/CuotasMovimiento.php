<?php

namespace App\Support;

use App\Http\Helpers;

/**
 * Arma las filas de movimiento_detalles (una por mes) para insertarlas
 * con un solo INSERT. Antes esta lógica estaba copiada en store(),
 * copiarStore() y storeAgregar() y hacía un INSERT por cuota.
 */
class CuotasMovimiento
{
    public static function filas(
        array $datos,
        int $movimientoId,
        int $userId,
        int $plazo,
        float|int $montoCuota
    ): array {
        $ahora = now();
        $porcentajes = [];
        $montos = [];

        for ($u = 1; $u <= 5; $u++) {
            $porcentaje = $datos["user{$u}_porcentaje"] ?? null;
            // '' no es un valor válido para una columna numérica.
            $porcentaje = is_numeric($porcentaje) ? $porcentaje : null;
            $porcentajes[$u] = $porcentaje;
            $montos[$u] = Helpers::distruyeGasto($montoCuota, $porcentaje, $u === 1);
        }

        $filas = [];
        for ($m = 0; $m < $plazo; $m++) {
            $fila = [
                'periodo' => Helpers::addPeriodo($datos['periodo_inicio'], $m),
                'total' => $montoCuota,
            ];
            for ($u = 1; $u <= 5; $u++) {
                $fila["user{$u}_porcentaje"] = $porcentajes[$u];
                $fila["user{$u}_monto"] = $montos[$u];
            }
            $filas[] = $fila + [
                'movimiento_id' => $movimientoId,
                'estado_id' => $datos['estado_id'],
                'user_id' => $userId,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ];
        }

        return $filas;
    }
}
