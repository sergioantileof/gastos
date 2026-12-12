<?php

namespace App\Support;

use App\Models\CategoriaGasto;
use App\Models\TipoGasto;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rules\Exists;
use Illuminate\Validation\Rule;

/**
 * Relación tipo de gasto (padre) → categoría (hija), compartida por los
 * formularios de gasto, el filtro del listado y la API de integración.
 *
 * Una categoría sin tipo (categorías antiguas) es compatible con cualquier
 * tipo, para no bloquear datos existentes.
 */
class CategoriasPorTipo
{
    public const MENSAJE = 'La categoría no pertenece al tipo de gasto elegido.';

    /** Regla exists: la categoría es del usuario y del tipo indicado (o no tiene tipo). */
    public static function regla(int $userId, $tipoGastoId): Exists
    {
        return Rule::exists('categoria_gastos', 'id')
            ->where('user_id', $userId)
            ->where(fn ($q) => $q->whereNull('tipo_gasto_id')->orWhere('tipo_gasto_id', (int) $tipoGastoId));
    }

    /** Tipos y categorías del usuario, ordenados, con lo justo para armar los select. */
    public static function catalogo(int $userId): array
    {
        return [
            'tipos' => TipoGasto::where('user_id', $userId)->orderBy('descripcion')->get(['id', 'descripcion']),
            'categorias' => CategoriaGasto::where('user_id', $userId)->orderBy('descripcion')->get(['id', 'descripcion', 'tipo_gasto_id']),
        ];
    }

    /** ¿Se puede usar la categoría con el tipo? (sin tipo elegido, cualquiera sirve) */
    public static function compatible(Collection $categorias, $categoriaId, $tipoGastoId): bool
    {
        $cat = $categorias->firstWhere('id', (int) $categoriaId);
        if (! $cat) {
            return false;
        }

        return $cat->tipo_gasto_id === null || (string) $tipoGastoId === '' || (int) $cat->tipo_gasto_id === (int) $tipoGastoId;
    }

    /** Tipo al que pertenece una categoría (null si no tiene). */
    public static function tipoDe(Collection $categorias, $categoriaId): ?int
    {
        $tipo = $categorias->firstWhere('id', (int) $categoriaId)?->tipo_gasto_id;

        return $tipo === null ? null : (int) $tipo;
    }

    /**
     * Grupos para <optgroup>: [etiqueta => categorías].
     *  - Con tipo elegido: sus categorías + "Sin tipo asignado".
     *  - Sin tipo elegido: todas, agrupadas por tipo.
     * Una etiqueta '' significa "sin optgroup".
     */
    public static function grupos(Collection $tipos, Collection $categorias, $tipoGastoId): array
    {
        $sinTipo = $categorias->whereNull('tipo_gasto_id')->values();
        $grupos = [];

        if ((string) $tipoGastoId !== '') {
            $grupos[''] = $categorias->where('tipo_gasto_id', (int) $tipoGastoId)->values();
        } else {
            foreach ($tipos as $tipo) {
                $delTipo = $categorias->where('tipo_gasto_id', $tipo->id)->values();
                if ($delTipo->isNotEmpty()) {
                    $grupos[ucwords($tipo->descripcion)] = $delTipo;
                }
            }
        }

        if ($sinTipo->isNotEmpty()) {
            $grupos['Sin tipo asignado'] = $sinTipo;
        }

        return $grupos;
    }

    /** Datos para el select dependiente en JavaScript (formularios sin Livewire). */
    public static function json(Collection $categorias): array
    {
        return $categorias->map(fn ($c) => [
            'id' => (int) $c->id,
            'texto' => ucwords($c->descripcion),
            'tipo' => $c->tipo_gasto_id === null ? null : (int) $c->tipo_gasto_id,
        ])->values()->all();
    }
}
