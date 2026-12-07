<?php

namespace App\Http\Controllers;

use App\Models\Movimiento;
use App\Models\MovimientoDetalle;
use App\Models\UserAcceso;
use App\Models\Estado;
use App\Models\TipoGasto;
use App\Models\CategoriaGasto;
use App\Models\Proveedore;
use App\Models\MedioPago;
use App\Support\CuotasMovimiento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\MovimientoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

class MovimientoController extends Controller
{
    /** Columnas de reparto válidas para un usuario invitado. */
    public const CAMPOS_COMPARTIDOS = ['user2_monto', 'user3_monto', 'user4_monto', 'user5_monto'];

    /** Tipo de proyección => [tabla catálogo, columna FK en movimientos, título]. */
    private const PROYECCIONES = [
        'categ'  => ['categoria_gastos', 'categoria_gasto_id', 'Categorías'],
        'medpag' => ['medio_pagos', 'medio_pago_id', 'Medios de Pago'],
        'tipgas' => ['tipo_gastos', 'tipo_gasto_id', 'Tipo de Gastos'],
    ];

	public function index()
    {
        $user = Auth::user();

        $datos = Movimiento::leftJoin("estados","estados.id","movimientos.estado_id")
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
                        ->where("movimientos.user_id", "=", $user->id)
                        ->where("movimientos.periodo_termino", ">=", DB::Raw("TO_CHAR(CURRENT_DATE, 'YYYY-MM-01')::date"))
						->where("movimientos.estado_id", "!=", 2)
                        ->get();

        return view('admin.movimientos.index')->with('datos', $datos)->with('user', $user);
    }

    public function create()
    {
        $user = Auth::user();

        return view('admin.movimientos.create', $this->catalogos($user->id))
                    ->with('user', $user);
    }

    public function store(MovimientoRequest $request)
    {
        $this->guardarMovimiento($request);

        Session::flash('mensaje','Se ha agregado un nuevo Movimiento: ' . ucwords($request['descripcion']));
        return redirect('movimientos');
    }

    public function copiarStore(MovimientoRequest $request)
    {
        $this->guardarMovimiento($request);

        Session::flash('mensaje','Se ha copiado el Movimiento: ' . ucwords($request['descripcion']));
        return redirect('movimientos');
    }

    /**
     * Crea el movimiento y todas sus cuotas dentro de una transacción.
     * - insertGetId evita el error de concurrencia de latest('id') (que podía
     *   asociar las cuotas al movimiento de otro usuario).
     * - Las cuotas se insertan con un solo INSERT.
     */
    private function guardarMovimiento(MovimientoRequest $request): void
    {
        DB::transaction(function () use ($request) {
            $userId = Auth::id();
            $ahora = now();

            $movimientoId = Movimiento::insertGetId([
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'descripcion' => $request['descripcion'],
                'estado_id' => $request['estado_id'],
                'user_id' => $userId,
                'tipo_gasto_id' => $request['tipo_gasto_id'],
                'categoria_gasto_id' => $request['categoria_gasto_id'],
                'proveedor_id' => $request['proveedor_id'],
                'medio_pago_id' => $request['medio_pago_id'],
                'plazo' => $request['plazo'],
                'periodo_inicio' => $request['periodo_inicio'],
                'periodo_termino' => $request['periodo_termino'],
                'dia_vence' => $request['dia_vence'],
                'total' => $request['total'],
                'created_at' => $ahora,
                'updated_at' => $ahora,
                'fecha' => $request['fecha'],
            ]);

            $plazoOriginal = (int) $request['plazo'];
            $montoCuota = ($plazoOriginal === 0) ? $request['total'] : ceil($request['total'] / $plazoOriginal);
            $plazo = ($plazoOriginal === 0) ? 24 : $plazoOriginal;

            MovimientoDetalle::insert(
                CuotasMovimiento::filas($request->all(), $movimientoId, $userId, $plazo, $montoCuota)
            );
        });
    }

    public function show($id)
    {
        $user = Auth::user();

        $dato = Movimiento::where("user_id", "=", $user->id)->where("id", "=", $id)->firstOrFail();

        return view('admin.movimientos.show')->with('dato', $dato)->with('user', $user);
    }

    public function edit($id)
    {
        $user = Auth::user();

        $dato = Movimiento::where("user_id", "=", $user->id)->where("id", "=", $id)->firstOrFail();

        return view('admin.movimientos.edit', $this->catalogos($user->id))
                    ->with('dato', $dato)
                    ->with('user', $user);
    }

    public function copiar($id)
    {
        $user = Auth::user();

        $dato = Movimiento::where("user_id", "=", $user->id)->where("id", "=", $id)->firstOrFail();

		$movDet = MovimientoDetalle::where("user_id", "=", $user->id)
										->where("movimiento_id", "=", $dato->id)
										->where("periodo", "=", $dato->periodo_inicio)
										->first();

        return view('admin.movimientos.copiar', $this->catalogos($user->id))
                    ->with('dato', $dato)
                    ->with('user', $user)
					->with('movDet', $movDet);
    }

    public function update(MovimientoRequest $request)
    {
            $afectados = Movimiento::where('id', $request['id'])
                ->where('user_id', Auth::id())
                ->update([
                    'slug' => str_replace(" ", "-", $request['descripcion']),
                    'descripcion' => $request['descripcion'],
                    'estado_id' => $request['estado_id'],
                    'tipo_gasto_id' => $request['tipo_gasto_id'],
                    'categoria_gasto_id' => $request['categoria_gasto_id'],
                    'proveedor_id' => $request['proveedor_id'],
                    'medio_pago_id' => $request['medio_pago_id'],
                    'plazo' => $request['plazo'],
                    'periodo_inicio' => $request['periodo_inicio'],
                    'periodo_termino' => $request['periodo_termino'],
                    'dia_vence' => $request['dia_vence'],
                    'total' => $request['total'],
                    'updated_at' => NOW()
                ]);

            abort_if($afectados === 0, 404);

            Session::flash('mensaje','Se ha modificado el Movimiento: ' . ucwords($request['descripcion']));
            return redirect('movimientos');
    }

    /**
     * Antes: dos subconsultas correlacionadas de ingresos por cada período.
     * Ahora: los ingresos se agregan una sola vez (CTE) y se unen por período.
     */
    public function periodos()
    {
        $user = Auth::user();

        $datos = DB::select("
            WITH ing AS (
                SELECT periodo_inicio AS periodo, SUM(total) AS total
                FROM ingresos
                WHERE user_id = ?
                AND estado_id IN (1, 4)
                GROUP BY periodo_inicio
            )
            SELECT
                 md.periodo
                ,SUM(md.total) AS total
                ,SUM(md.user1_monto) AS user1
                ,SUM(md.user2_monto) AS user2
                ,SUM(md.user3_monto) AS user3
                ,SUM(md.user4_monto) AS user4
                ,SUM(md.user5_monto) AS user5
                ,ing.total AS ingreso
                ,ROUND(ing.total::numeric - SUM(md.user1_monto)::numeric, 0) AS saldo
            FROM movimiento_detalles md
            LEFT JOIN ing ON ing.periodo = md.periodo
            WHERE md.periodo >= TO_CHAR(CURRENT_DATE + INTERVAL '-8 MONTH', 'YYYY-MM-01')::date
            AND md.periodo <= TO_CHAR(CURRENT_DATE + INTERVAL '30 MONTH', 'YYYY-MM-01')::date
            AND md.user_id = ?
            GROUP BY md.periodo, ing.total
            ORDER BY md.periodo
        ", [$user->id, $user->id]);

        return view('admin.movimientos.periodos')
									->with('datos', $datos)
									->with('user', $user);
    }

    /**
     * Antes: 13 subconsultas correlacionadas por cada fila del catálogo
     * (con 20 categorías eran 260 subconsultas). Ahora: una consulta agrupada
     * por (catálogo, mes) y el pivote mes0..mes12 se arma en PHP.
     */
    public function proyeccion($tipo)
    {
        abort_unless(isset(self::PROYECCIONES[$tipo]), 404);

        [$tabla, $fk, $titulo] = self::PROYECCIONES[$tipo];

        $user = Auth::user();

        $catalogo = DB::table($tabla)
                        ->where('user_id', $user->id)
                        ->orderBy('descripcion')
                        ->get(['id', 'descripcion']);

        $sumas = DB::table('movimiento_detalles as md')
                        ->join('movimientos as m', 'm.id', '=', 'md.movimiento_id')
                        ->where('md.user_id', $user->id)
                        ->whereIn('md.estado_id', [1, 3, 4])
                        ->whereRaw("md.periodo >= date_trunc('month', CURRENT_DATE)::date")
                        ->whereRaw("md.periodo <= (date_trunc('month', CURRENT_DATE) + INTERVAL '12 month')::date")
                        ->groupBy("m.$fk", 'mes')
                        ->selectRaw("m.$fk AS id")
                        ->selectRaw("((EXTRACT(YEAR FROM md.periodo) - EXTRACT(YEAR FROM CURRENT_DATE)) * 12
                                     + EXTRACT(MONTH FROM md.periodo) - EXTRACT(MONTH FROM CURRENT_DATE))::int AS mes")
                        ->selectRaw('SUM(md.total) AS total')
                        ->get()
                        ->groupBy('id');

        $datos = $catalogo->map(function ($fila) use ($sumas) {
            $porMes = isset($sumas[$fila->id]) ? $sumas[$fila->id]->keyBy('mes') : collect();
            for ($m = 0; $m <= 12; $m++) {
                $fila->{"mes$m"} = isset($porMes[$m]) ? $porMes[$m]->total : null;
            }
            return $fila;
        })->all();

        return view('admin.movimientos.proyeccion')
						->with('datos', $datos)
						->with('user', $user)
						->with('titulo', $titulo)
						->with('tipo', $tipo);
    }

    public function compartidos()
    {
        $user = Auth::user();

        $userAcceso = UserAcceso::where("user_invitado_id", "=", $user->id)->first();

        $campo = "user2_monto";
        $datoDetalles = [];

        if( $userAcceso ){

            // "campo" se usa como nombre de columna: solo se aceptan valores conocidos.
            abort_unless(in_array($userAcceso->campo, self::CAMPOS_COMPARTIDOS, true), 403);
            $campo = $userAcceso->campo;

            $datoDetalles = MovimientoDetalle::leftJoin("movimientos", "movimientos.id", "movimiento_detalles.movimiento_id")
                            ->leftJoin("estados", "estados.id", "movimiento_detalles.estado_id")
                            ->select(
                                        "movimiento_detalles.*"
                                        ,"movimientos.descripcion"
                                        ,"estados.descripcion as estado_descripcion"
                                    )
                            ->where("movimiento_detalles.user_id", "=", $userAcceso->user_id)
                            ->where("movimiento_detalles.$campo", ">", 0)
                            // Antes estaba fijo en "2021-06-01".
                            ->where("movimiento_detalles.periodo", "=", now()->startOfMonth()->toDateString())
                            ->where("movimiento_detalles.estado_id", "!=", 2)
                            ->get();
        }

        return view('admin.movimientos.compartidos')
                    ->with('datoDetalles', $datoDetalles)
                    ->with('user', $user)
                    ->with('campo', $campo);
    }

    public function exportar()
    {
        return view('admin.movimientos.exportar');
    }

    public function exportarExcel(Request $request)
    {
        $datos = $request->validate([
            'informe' => ['required', 'in:movimientos,ingresos'],
            'archivo' => ['nullable', 'string', 'max:100', 'regex:/^[\pL\pN _.-]+$/u'],
            'periodo_inicio' => ['required', 'date'],
            'periodo_termino' => ['required', 'date', 'after_or_equal:periodo_inicio'],
        ]);

        $archivo = (empty($datos['archivo']) ? "InformeDefault" : $datos['archivo']) . ".xlsx";

        // El usuario del informe es siempre el autenticado (antes venía del formulario).
        $export = ($datos['informe'] === "movimientos")
            ? new \App\Exports\DetalleMovimientoExport($datos, Auth::id())
            : new \App\Exports\DetalleIngresosExport($datos, Auth::id());

        return Excel::download($export, $archivo);
    }

    /** Catálogos del usuario para los formularios de alta/edición/copia. */
    private function catalogos(int $userId): array
    {
        return [
            'estados' => Estado::orderBy("descripcion", "asc")->get(),
            'tipoGastos' => TipoGasto::where("user_id", "=", $userId)->orderBy("descripcion", "asc")->get(),
            'categoriaGastos' => CategoriaGasto::where("user_id", "=", $userId)->orderBy("descripcion", "asc")->get(),
            'proveedores' => Proveedore::where("user_id", "=", $userId)->orderBy("descripcion", "asc")->get(),
            'medioPagos' => MedioPago::where("user_id", "=", $userId)->orderBy("descripcion", "asc")->get(),
        ];
    }
}
