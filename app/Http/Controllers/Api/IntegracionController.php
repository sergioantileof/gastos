<?php

namespace App\Http\Controllers\Api;

use App\Actions\CrearMovimiento;
use App\Http\Controllers\Controller;
use App\Http\Helpers;
use App\Http\Requests\MovimientoRequest;
use App\Models\Estado;
use App\Models\Movimiento;
use App\Models\Proveedore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Support\CategoriasPorTipo;
use Illuminate\Validation\Rule;

/** API para que otros sistemas consulten los catálogos y registren gastos (movimientos). */
class IntegracionController extends Controller
{
    /** Catálogos del usuario de la integración, para armar los selectores del sistema que envía el gasto. */
    public function catalogos(Request $request): JsonResponse
    {
        $uid = $request->user()->id;
        $lista = fn (string $tabla) => DB::table($tabla)->where('user_id', $uid)->orderBy('descripcion')->get(['id', 'descripcion']);

        return response()->json([
            'tipo_gastos'      => $lista('tipo_gastos'),
            // Cada categoría indica su tipo_gasto_id (null = sirve para cualquier tipo).
            'categoria_gastos' => DB::table('categoria_gastos')->where('user_id', $uid)->orderBy('descripcion')->get(['id', 'descripcion', 'tipo_gasto_id']),
            'medio_pagos'      => $lista('medio_pagos'),
            'proveedores'      => $lista('proveedores'),
            'estados'          => Estado::orderBy('id')->get(['id', 'descripcion']),
            'estado_por_defecto' => $this->estadoPorDefecto(),
        ]);
    }

    /** Crea un gasto (movimiento con sus cuotas). Si la referencia ya existe devuelve el gasto existente sin duplicarlo. */
    public function crearGasto(Request $request): JsonResponse
    {
        $uid = $request->user()->id;
        $delUsuario = fn (string $tabla) => Rule::exists($tabla, 'id')->where('user_id', $uid);

        $datos = Validator::make($request->all(), [
            'referencia'         => ['required', 'string', 'max:80'],
            'descripcion'        => ['required', 'string', 'max:70'],
            'total'              => ['required', 'numeric', 'gt:0'],
            'fecha'              => ['nullable', 'date'],
            'periodo_inicio'     => ['required', 'date'],
            'plazo'              => ['nullable', 'integer', 'between:1,120'],
            'dia_vence'          => ['nullable', 'integer', 'between:1,31'],
            'estado_id'          => ['nullable', 'integer', 'exists:estados,id'],
            'tipo_gasto_id'      => ['required', 'integer', $delUsuario('tipo_gastos')],
            'categoria_gasto_id' => ['required', 'integer', CategoriasPorTipo::regla($uid, $request->input('tipo_gasto_id'))],
            'medio_pago_id'      => ['required', 'integer', $delUsuario('medio_pagos')],
            'proveedor_id'       => ['nullable', 'integer', $delUsuario('proveedores')],
            'proveedor_nombre'   => ['nullable', 'string', 'max:120'],
            'user1_porcentaje'   => ['nullable', 'numeric', 'min:0'],
            'user2_porcentaje'   => ['nullable', 'numeric', 'min:0'],
            'user3_porcentaje'   => ['nullable', 'numeric', 'min:0'],
            'user4_porcentaje'   => ['nullable', 'numeric', 'min:0'],
            'user5_porcentaje'   => ['nullable', 'numeric', 'min:0'],
        ], ['categoria_gasto_id.exists' => CategoriasPorTipo::MENSAJE])->after(function ($v) use ($request) {
            if (!$request->filled('proveedor_id') && !trim((string) $request->input('proveedor_nombre'))) {
                $v->errors()->add('proveedor_id', 'Indica proveedor_id o proveedor_nombre.');
            }
        })->validate();

        $existente = Movimiento::where('user_id', $uid)->where('referencia_externa', $datos['referencia'])->first();
        if ($existente) {
            return response()->json(['id' => $existente->id, 'creado' => false, 'mensaje' => 'El gasto ya estaba registrado.'], 200);
        }

        $estadoId = $datos['estado_id'] ?? $this->estadoPorDefecto();
        $proveedorId = $datos['proveedor_id'] ?? $this->proveedorPorNombre($uid, trim($datos['proveedor_nombre']), $estadoId);

        $periodo = date('Y-m-01', strtotime($datos['periodo_inicio']));
        $plazo = (int) ($datos['plazo'] ?? 1);

        $id = app(CrearMovimiento::class)->ejecutar([
            'descripcion'        => $datos['descripcion'],
            'estado_id'          => $estadoId,
            'tipo_gasto_id'      => $datos['tipo_gasto_id'],
            'categoria_gasto_id' => $datos['categoria_gasto_id'],
            'proveedor_id'       => $proveedorId,
            'medio_pago_id'      => $datos['medio_pago_id'],
            'plazo'              => $plazo,
            'periodo_inicio'     => $periodo,
            'periodo_termino'    => Helpers::addPeriodo($periodo, $plazo - 1),
            'dia_vence'          => $datos['dia_vence'] ?? (int) date('j', strtotime($datos['fecha'] ?? $datos['periodo_inicio'])),
            'total'              => $datos['total'],
            'fecha'              => $datos['fecha'] ?? null,
            'referencia_externa' => $datos['referencia'],
            'user1_porcentaje'   => $datos['user1_porcentaje'] ?? 100,
            'user2_porcentaje'   => $datos['user2_porcentaje'] ?? null,
            'user3_porcentaje'   => $datos['user3_porcentaje'] ?? null,
            'user4_porcentaje'   => $datos['user4_porcentaje'] ?? null,
            'user5_porcentaje'   => $datos['user5_porcentaje'] ?? null,
        ], $uid);

        return response()->json(['id' => $id, 'creado' => true, 'mensaje' => 'Gasto registrado.'], 201);
    }

    private function estadoPorDefecto(): int
    {
        return (int) (config('integracion.estado_id')
            ?? Estado::whereRaw('LOWER(descripcion) = ?', ['activo'])->value('id')
            ?? Estado::min('id') ?? 1);
    }

    /** Busca el proveedor por nombre (sin distinguir mayúsculas) en el catálogo del usuario; si no existe lo crea. */
    private function proveedorPorNombre(int $uid, string $nombre, int $estadoId): int
    {
        $nombre = mb_substr($nombre, 0, 40);
        $p = Proveedore::where('user_id', $uid)->whereRaw('LOWER(descripcion) = ?', [mb_strtolower($nombre)])->first();
        if ($p) {
            return $p->id;
        }

        return Proveedore::create([
            'slug' => str_replace(' ', '-', $nombre), 'descripcion' => $nombre, 'estado_id' => $estadoId, 'user_id' => $uid,
        ])->id;
    }
}
