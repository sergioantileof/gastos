<?php

namespace App\Http\Controllers;

use App\Http\Helpers;
use App\Models\Movimiento;
use App\Models\MovimientoDetalle;
use App\Models\Estado;
use App\Support\CuotasMovimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\MovimientoDetalleRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class MovimientoDetalleController extends Controller
{
    /** Movimiento del usuario autenticado o 404. */
    private function movimientoDelUsuario($id): Movimiento
    {
        return Movimiento::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
    }

    private function datosMovimiento($id)
    {
        return Movimiento::leftJoin("estados","estados.id","movimientos.estado_id")
                        ->leftJoin("tipo_gastos","tipo_gastos.id","movimientos.tipo_gasto_id")
                        ->leftJoin("categoria_gastos","categoria_gastos.id","movimientos.categoria_gasto_id")
                        ->leftJoin("proveedores","proveedores.id","movimientos.proveedor_id")
                        ->leftJoin("medio_pagos","medio_pagos.id","movimientos.medio_pago_id")
                        ->select(
                                     "movimientos.*"
                                    ,"estados.descripcion as estado_descripcion"
                                    ,"tipo_gastos.descripcion as tipo_gasto_descripcion"
                                    ,"categoria_gastos.descripcion as categoria_gasto_descripcion"
                                    ,"proveedores.descripcion as proveedor_descripcion"
                                    ,"medio_pagos.descripcion as medio_pago_descripcion"
                                )
                        ->where("movimientos.user_id", "=", Auth::id())
                        ->where("movimientos.id", "=", $id)
						->where("movimientos.estado_id", "!=", 2)
                        ->first();
    }

    public function show($id)
    {
        $user = Auth::user();

        $mesActual = date("Y-m-01", time());

        $datos = $this->datosMovimiento($id);

        $datoDetalles = MovimientoDetalle::where("movimiento_detalles.user_id", "=", $user->id)
                            ->where("movimiento_detalles.movimiento_id", "=", $id)
                            // ?todas=1 muestra también las cuotas de meses pasados.
                            ->when(! request()->boolean('todas'), fn ($q) => $q->where("movimiento_detalles.periodo", ">=", $mesActual))
							->where("movimiento_detalles.estado_id", "!=", 2)
                            ->orderBy("movimiento_detalles.periodo")
                            ->get();

        abort_unless($datos, 404);

        return view('admin.movimientodetalles.index')
                        ->with('datos', $datos)
                        ->with('user', $user)
                        ->with('datoDetalles', $datoDetalles)
                        ->with('mesActual', $mesActual);
    }

    /**
     * La vista monta el componente Livewire EditarCuota, que comprueba que la
     * cuota sea del usuario (antes se buscaba con "id >= idDet").
     */
    public function edit($id, $idDet, $estado)
    {
        return view('admin.movimientodetalles.edit', compact('id', 'idDet', 'estado'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => ['required', 'integer'],
            'total' => ['required', 'numeric', 'min:0'],
            'estado_id' => ['required', 'integer', 'exists:estados,id'],
            'estado' => ['required', 'integer'],
            'periodo' => ['required', 'date'],
            'observacion' => ['nullable', 'string', 'max:255'],
            'user1_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100', \App\Support\Participantes::reglaMaximo100(
                fn () => array_map(fn ($u) => $request["user{$u}_porcentaje"], [1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5])
            )],
            'user2_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'user3_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'user4_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'user5_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $montoCuota = $request['total'];

        $afectados = MovimientoDetalle::where("id", $request['id'])
            ->where("user_id", Auth::id())
            ->update($this->reparto($montoCuota, fn ($u) => $request["user{$u}_porcentaje"]) + [
                'total' => $montoCuota,
                'estado_id' => $request['estado_id'],
                'updated_at' => NOW(),
                'observacion' => $request['observacion'],
            ]);

        abort_if($afectados === 0, 404);

        Session::flash('mensaje','Se ha modificado el Detalle de Movimiento: ' . ucwords($request['total']));
        return redirect('movimientodetalles/mes/'.$request['periodo'].'/'.(int) $request['estado']);
    }

    public function mes(string $periodo, int $estado)
    {
        return view('admin.movimientodetalles.mes', compact('periodo', 'estado'));
    }

    /**
     * Cuotas del mes filtradas por tipo de gasto, categoría o medio de pago
     * (enlaces desde "Proyección"). Lo resuelve el componente Livewire Mes.
     */
    public function detalle($id, $tipo, $periodo)
    {
        abort_unless(isset(\App\Livewire\Admin\MovimientoDetalle\Mes::FILTROS[$tipo]), 404);

        return view('admin.movimientodetalles.mes', [
            'periodo' => $periodo,
            'estado' => 0,
            'filtroTipo' => $tipo,
            'filtroId' => (int) $id,
        ]);
    }

    /**
     * Antes: $periodo (de la URL) se concatenaba en el SQL => inyección SQL.
     * Ahora todos los valores van como parámetros enlazados.
     */
    public function mesResumen($periodo)
    {
        $user = Auth::user();

        $resumen = function (string $tabla, string $fk) use ($periodo, $user) {
            return DB::select("
                SELECT
                     $tabla.descripcion AS descripcion
                    ,SUM(md.total) AS total
                    ,SUM(md.user1_monto) AS user1
                    ,SUM(md.user2_monto) AS user2
                    ,SUM(md.user3_monto) AS user3
                    ,SUM(md.user4_monto) AS user4
                    ,SUM(md.user5_monto) AS user5
                FROM movimiento_detalles md
                LEFT JOIN movimientos ON (md.movimiento_id = movimientos.id)
                LEFT JOIN $tabla ON (movimientos.$fk = $tabla.id)
                WHERE md.periodo = ?
                AND md.user_id = ?
                AND md.estado_id != 2
                GROUP BY $tabla.descripcion
            ", [$periodo, $user->id]);
        };

        // $tabla y $fk son constantes del código, nunca vienen del usuario.
        $datos = $resumen('medio_pagos', 'medio_pago_id');
        $categorias = $resumen('categoria_gastos', 'categoria_gasto_id');
        $tipos = $resumen('tipo_gastos', 'tipo_gasto_id');

        return view('admin.movimientodetalles.resumenes')
                    ->with('datos', $datos)
                    ->with('categorias', $categorias)
                    ->with('tipos', $tipos)
                    ->with('user', $user)
                    ->with('periodo', $periodo);
    }

    public function mesEstado($estado, $periodo)
    {
        $datos = DB::select("
            SELECT
                 UPPER(medio_pagos.descripcion) AS descripcion
                ,medio_pagos.id AS id
                ,SUM(movimiento_detalles.total) AS total
                ,SUM(movimiento_detalles.user1_monto) AS user1
                ,SUM(movimiento_detalles.user2_monto) AS user2
                ,SUM(movimiento_detalles.user3_monto) AS user3
                ,SUM(movimiento_detalles.user4_monto) AS user4
                ,SUM(movimiento_detalles.user5_monto) AS user5
            FROM movimiento_detalles
            LEFT JOIN movimientos ON (movimientos.id = movimiento_detalles.movimiento_id)
            LEFT JOIN medio_pagos ON (medio_pagos.id = movimientos.medio_pago_id)
            WHERE movimiento_detalles.periodo = ?
            AND movimiento_detalles.estado_id = ?
            AND movimiento_detalles.user_id = ?
            GROUP BY medio_pagos.descripcion, medio_pagos.id
            ORDER BY medio_pagos.descripcion ASC
        ", [$periodo, (int) $estado, Auth::id()]);

        return view('admin.movimientodetalles.mesestado')
                    ->with('datos', $datos)
					->with('periodo', $periodo);
    }

    public function mesEstadoDetalle($estado, $MedioPago, $periodo)
    {
        $datos = DB::select("
            SELECT
                 UPPER(movimientos.descripcion) AS descripcion
                ,movimientos.id AS id
                ,(movimiento_detalles.total) AS total
                ,(movimiento_detalles.user1_monto) AS user1
                ,(movimiento_detalles.user2_monto) AS user2
                ,(movimiento_detalles.user3_monto) AS user3
                ,(movimiento_detalles.user4_monto) AS user4
                ,(movimiento_detalles.user5_monto) AS user5
            FROM movimiento_detalles
            LEFT JOIN movimientos ON (movimientos.id = movimiento_detalles.movimiento_id)
            LEFT JOIN medio_pagos ON (medio_pagos.id = movimientos.medio_pago_id)
            WHERE movimiento_detalles.periodo = ?
            AND movimiento_detalles.estado_id = ?
            AND medio_pagos.id = ?
            AND movimiento_detalles.user_id = ?
            ORDER BY movimientos.descripcion ASC
        ", [$periodo, (int) $estado, (int) $MedioPago, Auth::id()]);

        return view('admin.movimientodetalles.mesestadodetalle')
                    ->with('datos', $datos)
					->with('periodo', $periodo);
    }

    public function agregar($id)
    {
        $user = Auth::user();

        $estados = Estado::orderBy("descripcion", "asc")->get();

		$movimiento = $this->movimientoDelUsuario($id);

        return view('admin.movimientodetalles.agregar')
                    ->with('user', $user)
                    ->with('estados', $estados)
					->with('movimiento', $movimiento);
    }

    public function storeAgregar(MovimientoDetalleRequest $request)
    {
        // El movimiento debe ser del usuario (antes se podían agregar cuotas a uno ajeno).
        $movimiento = $this->movimientoDelUsuario($request['movimiento_id']);

        MovimientoDetalle::insert(CuotasMovimiento::filas(
            $request->all(),
            $movimiento->id,
            Auth::id(),
            (int) $request['plazo'],
            $request['total']
        ));

        Session::flash('mensaje','Se han agregado nuevos movimientos para: ' . ucwords($request['descripcion']));
        return redirect('movimientodetalles/show/'.$movimiento->id);
    }

    public function modificar(Request $request)
    {
        $user = Auth::user();

		if( empty($request['IdDetMov']) ){
            Session::flash('mensajeErr','Debes seleccionar a lo menos un Detalle de Movimiento');
            return redirect('movimientodetalles/show/'.(int) $request['movimiento_id']);
		}

        $request->validate([
            'movimiento_id' => ['required', 'integer'],
            'IdDetMov' => ['required', 'array', 'max:500'],
            'IdDetMov.*' => ['integer'],
        ]);

		$movimiento = $this->movimientoDelUsuario($request['movimiento_id']);

		$movimientosDetalles = MovimientoDetalle::whereIn("id", $request['IdDetMov'])
                                    ->where("user_id", $user->id)
                                    ->where("movimiento_id", $movimiento->id)
                                    ->get();

        $estados = Estado::orderBy("descripcion", "asc")->get();

        return view('admin.movimientodetalles.modificar')
                    ->with('user', $user)
                    ->with('estados', $estados)
					->with('datos', $movimiento)
					->with('datoDetalles', $movimientosDetalles);
    }

    public function updateModificar(Request $request)
    {
        $request->validate([
            'movimiento_id' => ['required', 'integer'],
            'IdDetMov' => ['required', 'array', 'max:500'],
            'IdDetMov.*' => ['integer'],
            'total' => ['required', 'array'],
            'total.*' => ['required', 'numeric', 'min:0'],
            'user1_porcentaje.*' => ['nullable', 'numeric', 'min:0'],
            'user2_porcentaje.*' => ['nullable', 'numeric', 'min:0'],
            'user3_porcentaje.*' => ['nullable', 'numeric', 'min:0'],
            'user4_porcentaje.*' => ['nullable', 'numeric', 'min:0'],
            'user5_porcentaje.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $movimiento = $this->movimientoDelUsuario($request['movimiento_id']);

        // El reparto de cada cuota no puede superar el 100%.
        foreach ($request['IdDetMov'] as $m => $idDetalle) {
            $suma = 0;
            for ($u = 1; $u <= 5; $u++) {
                $suma += (float) ($request["user{$u}_porcentaje"][$m] ?? 0);
            }
            if (round($suma, 2) > 100) {
                return back()->withInput()->withErrors(['total' => 'El reparto de una de las cuotas suma ' . round($suma, 2) . '%: no puede superar el 100%.']);
            }
        }

        DB::transaction(function () use ($request, $movimiento) {
			foreach ($request['IdDetMov'] as $m => $idDetalle) {

                $montoCuota = $request['total'][$m];

                MovimientoDetalle::where("id", $idDetalle)
                    ->where("user_id", Auth::id())
                    ->where("movimiento_id", $movimiento->id)
                    ->update($this->reparto($montoCuota, fn ($u) => $request["user{$u}_porcentaje"][$m] ?? null) + [
                        'total' => $montoCuota,
                        'updated_at' => NOW(),
                    ]);
			}
        });

        Session::flash('mensaje','Se han modificado los Detalles de Movimientos: ' . ucwords($request['descripcion']));
        return redirect('movimientodetalles/show/'.$movimiento->id);
    }

    /** Columnas userN_porcentaje / userN_monto para un monto dado. */
    private function reparto($montoCuota, callable $porcentajeDe): array
    {
        $columnas = [];
        for ($u = 1; $u <= 5; $u++) {
            $porcentaje = $porcentajeDe($u);
            $columnas["user{$u}_porcentaje"] = $porcentaje;
            $columnas["user{$u}_monto"] = Helpers::distruyeGasto($montoCuota, $porcentaje, true);
        }
        return $columnas;
    }
}
