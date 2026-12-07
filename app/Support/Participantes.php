<?php

namespace App\Support;

use App\Models\User;
use App\Models\UserAcceso;

/**
 * Nombres de los participantes del reparto de un gasto:
 * 1 = el usuario dueño, 2..5 = los invitados registrados en "Accesos"
 * (campo user2_monto ... user5_monto).
 */
class Participantes
{
    /** @return array<int, string> */
    public static function nombres(User $user): array
    {
        $nombres = [1 => trim($user->name . ' (tú)')];

        $invitados = UserAcceso::join('users', 'users.id', '=', 'user_accesos.user_invitado_id')
            ->where('user_accesos.user_id', $user->id)
            ->get(['user_accesos.campo', 'users.name', 'users.apellido']);

        foreach ($invitados as $inv) {
            if (preg_match('/^user([2-5])_monto$/', $inv->campo, $m)) {
                $nombres[(int) $m[1]] = trim($inv->name . ' ' . $inv->apellido);
            }
        }

        for ($u = 2; $u <= 5; $u++) {
            $nombres[$u] ??= "Participante $u";
        }

        ksort($nombres);

        return $nombres;
    }

    /**
     * Regla de validación: la suma de los porcentajes de los 5 participantes
     * no puede superar el 100%. $valores devuelve [1 => %, ..., 5 => %].
     */
    public static function reglaMaximo100(callable $valores): \Closure
    {
        return function (string $atributo, $valor, \Closure $fallar) use ($valores) {
            $suma = round(array_sum(array_map(fn ($v) => is_numeric($v) ? (float) $v : 0, $valores())), 2);
            if ($suma > 100) {
                $fallar('El reparto suma ' . rtrim(rtrim(number_format($suma, 2, ',', '.'), '0'), ',') . '%: no puede superar el 100%.');
            }
        };
    }
}
