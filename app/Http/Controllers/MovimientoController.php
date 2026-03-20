<?php

namespace App\Http\Controllers;

use App\Http\Helpers;
use App\Models\Movimiento;
use App\Models\MovimientoDetalle;
use App\Models\UserAcceso;
use App\Models\Estado;
use App\Models\TipoGasto;
use App\Models\CategoriaGasto;
use App\Models\Proveedore;
use App\Models\MedioPago;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\MovimientoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

class MovimientoController extends Controller
{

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

        $estados = Estado::orderBy("descripcion", "asc")->get();
        $tipoGastos = TipoGasto::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();
        $categoriaGastos = CategoriaGasto::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();
        $proveedores = Proveedore::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();
        $medioPagos = MedioPago::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();

        return view('admin.movimientos.create')
                    ->with('user', $user)
                    ->with('estados', $estados)
                    ->with('tipoGastos', $tipoGastos)
                    ->with('categoriaGastos', $categoriaGastos)
                    ->with('proveedores', $proveedores)
                    ->with('medioPagos', $medioPagos);
    }

    public function store(MovimientoRequest $request)
    {
            Movimiento::insert([
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'descripcion' => $request['descripcion'],
                'estado_id' => $request['estado_id'],
                'user_id' => $request['user_id'],
                'tipo_gasto_id' => $request['tipo_gasto_id'],
                'categoria_gasto_id' => $request['categoria_gasto_id'],
                'proveedor_id' => $request['proveedor_id'],
                'medio_pago_id' => $request['medio_pago_id'],
                'plazo' => $request['plazo'],
                'periodo_inicio' => $request['periodo_inicio'],
                'periodo_termino' => $request['periodo_termino'],
                'dia_vence' => $request['dia_vence'],
                'total' => $request['total'],
                'created_at' => NOW(),
                'updated_at' => NOW(),
				'fecha' => $request['fecha'],				
            ]);

            $movimiento = Movimiento::latest('id')->first();

            $montoCuota = ($request['plazo'] == 0) ? $request['total'] : ceil($request['total'] / $request['plazo']);
            
            $plazo = ($request['plazo'] == 0) ? 24 : $request['plazo'];

            for( $m = 0 ; $m < $plazo ; $m++ ){

                $user1_porcentaje = $request['user1_porcentaje'];
                $user1_monto = Helpers::distruyeGasto($montoCuota, $user1_porcentaje, true);

                $user2_porcentaje = $request['user2_porcentaje'];
                $user2_monto = Helpers::distruyeGasto($montoCuota, $user2_porcentaje);

                $user3_porcentaje = $request['user3_porcentaje'];
                $user3_monto = Helpers::distruyeGasto($montoCuota, $user3_porcentaje);

                $user4_porcentaje = $request['user4_porcentaje'];
                $user4_monto = Helpers::distruyeGasto($montoCuota, $user4_porcentaje);

                $user5_porcentaje = $request['user5_porcentaje'];
                $user5_monto = Helpers::distruyeGasto($montoCuota, $user5_porcentaje);

                MovimientoDetalle::insert([
                    'periodo' => Helpers::addPeriodo($request['periodo_inicio'], $m),
                    'total' => $montoCuota,
                    'user1_porcentaje' => $user1_porcentaje,
                    'user1_monto' => $user1_monto,
                    'user2_porcentaje' => $user2_porcentaje,
                    'user2_monto' => $user2_monto,
                    'user3_porcentaje' => $user3_porcentaje,
                    'user3_monto' => $user3_monto,
                    'user4_porcentaje' => $user4_porcentaje,
                    'user4_monto' => $user4_monto,
                    'user5_porcentaje' => $user5_porcentaje,
                    'user5_monto' => $user5_monto,
                    'movimiento_id' => $movimiento->id,
                    'estado_id' => $request['estado_id'],
                    'user_id' => $request['user_id'],
                    'created_at' => NOW(),
                    'updated_at' => NOW()              
                ]);
            
            }
            
            Session::flash('mensaje','Se ha agregado un nuevo Movimiento: ' . ucwords($request['descripcion']));
            return redirect('movimientos');            
    }

    public function copiarStore(MovimientoRequest $request)
    {
            Movimiento::insert([
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'descripcion' => $request['descripcion'],
                'estado_id' => $request['estado_id'],
                'user_id' => $request['user_id'],
                'tipo_gasto_id' => $request['tipo_gasto_id'],
                'categoria_gasto_id' => $request['categoria_gasto_id'],
                'proveedor_id' => $request['proveedor_id'],
                'medio_pago_id' => $request['medio_pago_id'],
                'plazo' => $request['plazo'],
                'periodo_inicio' => $request['periodo_inicio'],
                'periodo_termino' => $request['periodo_termino'],
                'dia_vence' => $request['dia_vence'],
                'total' => $request['total'],
                'created_at' => NOW(),
                'updated_at' => NOW(),
				'fecha' => $request['fecha']				
            ]);

            $movimiento = Movimiento::latest('id')->first();

            $montoCuota = ($request['plazo'] == 0) ? $request['total'] : ceil($request['total'] / $request['plazo']);
            
            $plazo = ($request['plazo'] == 0) ? 24 : $request['plazo'];

            for( $m = 0 ; $m < $plazo ; $m++ ){

                $user1_porcentaje = $request['user1_porcentaje'];
                $user1_monto = Helpers::distruyeGasto($montoCuota, $user1_porcentaje, true);

                $user2_porcentaje = $request['user2_porcentaje'];
                $user2_monto = Helpers::distruyeGasto($montoCuota, $user2_porcentaje);

                $user3_porcentaje = $request['user3_porcentaje'];
                $user3_monto = Helpers::distruyeGasto($montoCuota, $user3_porcentaje);

                $user4_porcentaje = $request['user4_porcentaje'];
                $user4_monto = Helpers::distruyeGasto($montoCuota, $user4_porcentaje);

                $user5_porcentaje = $request['user5_porcentaje'];
                $user5_monto = Helpers::distruyeGasto($montoCuota, $user5_porcentaje);

                MovimientoDetalle::insert([
                    'periodo' => Helpers::addPeriodo($request['periodo_inicio'], $m),
                    'total' => $montoCuota,
                    'user1_porcentaje' => $user1_porcentaje,
                    'user1_monto' => $user1_monto,
                    'user2_porcentaje' => $user2_porcentaje,
                    'user2_monto' => $user2_monto,
                    'user3_porcentaje' => $user3_porcentaje,
                    'user3_monto' => $user3_monto,
                    'user4_porcentaje' => $user4_porcentaje,
                    'user4_monto' => $user4_monto,
                    'user5_porcentaje' => $user5_porcentaje,
                    'user5_monto' => $user5_monto,
                    'movimiento_id' => $movimiento->id,
                    'estado_id' => $request['estado_id'],
                    'user_id' => $request['user_id'],
                    'created_at' => NOW(),
                    'updated_at' => NOW()              
                ]);
            
            }
            
            Session::flash('mensaje','Se ha copiado el Movimiento: ' . ucwords($request['descripcion']));
            return redirect('movimientos');            
    }

    public function show($id)
    {

        $user = Auth::user();

        $dato = Movimiento::where("user_id", "=", $user->id)->where("id", "=", $id)->first();

        return view('admin.movimientos.show')->with('dato', $dato)->with('user', $user);        

    }

    public function edit($id)
    {

        $user = Auth::user();

        $dato = Movimiento::where("user_id", "=", $user->id)->where("id", "=", $id)->first();
        $estados = Estado::orderBy("descripcion", "asc")->get();
        $tipoGastos = TipoGasto::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();
        $categoriaGastos = CategoriaGasto::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();
        $proveedores = Proveedore::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();
        $medioPagos = MedioPago::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();

        return view('admin.movimientos.edit')
                    ->with('dato', $dato)
                    ->with('user', $user)
                    ->with('estados', $estados)
                    ->with('tipoGastos', $tipoGastos)
                    ->with('categoriaGastos', $categoriaGastos)
                    ->with('proveedores', $proveedores)
                    ->with('medioPagos', $medioPagos);

    }

    public function copiar($id)
    {

        $user = Auth::user();

        $dato = Movimiento::where("user_id", "=", $user->id)->where("id", "=", $id)->first();
        $estados = Estado::orderBy("descripcion", "asc")->get();
        $tipoGastos = TipoGasto::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();
        $categoriaGastos = CategoriaGasto::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();
        $proveedores = Proveedore::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();
        $medioPagos = MedioPago::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();

		$periodo = $dato->periodo_inicio;
		$user_id = $dato->user_id;
		$mov_id = $dato->id;

		$movDet = MovimientoDetalle::where("user_id", "=", $user_id)
										->where("movimiento_id", "=", $mov_id)
										->where("periodo", "=", $periodo)
										->first();

        return view('admin.movimientos.copiar')
                    ->with('dato', $dato)
                    ->with('user', $user)
                    ->with('estados', $estados)
                    ->with('tipoGastos', $tipoGastos)
                    ->with('categoriaGastos', $categoriaGastos)
                    ->with('proveedores', $proveedores)
                    ->with('medioPagos', $medioPagos)
					->with('movDet', $movDet);

    }

    public function update(MovimientoRequest $request)
    {
            Movimiento::where('id', $request['id'])->update([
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
            
            Session::flash('mensaje','Se ha modificado el Movimiento: ' . ucwords($request['descripcion']));
            return redirect('movimientos');  
    }

    public function periodos()
    {

        $user = Auth::user();
        $user_id = $user->id;
        
        $datos = DB::select("
                                SELECT 
                                 md.periodo
                                ,SUM(md.total) as total
                                ,SUM(md.user1_monto) as user1
                                ,SUM(md.user2_monto) as user2
                                ,SUM(md.user3_monto) as user3
                                ,SUM(md.user4_monto) as user4
                                ,SUM(md.user5_monto) as user5
								,(SELECT SUM(ingresos.total) 
									FROM ingresos 
									WHERE ingresos.periodo_inicio = md.periodo 
									AND ingresos.user_id = '$user_id' 
									AND ingresos.estado_id IN(1, 4) ) as ingreso
								,(round( (SELECT SUM(ingresos.total) 
									FROM ingresos 
									WHERE ingresos.periodo_inicio = md.periodo 
									AND ingresos.user_id = '$user_id' 
									AND ingresos.estado_id IN(1, 4) )::numeric - SUM(md.user1_monto)::numeric, 0)) as saldo
                                FROM movimiento_detalles md
                                WHERE md.periodo >= TO_CHAR(CURRENT_DATE + INTERVAL '-8 MONTH', 'YYYY-MM-01')::date
								AND md.periodo <= TO_CHAR(CURRENT_DATE + INTERVAL '30 MONTH', 'YYYY-MM-01')::date
                                AND md.user_id = '$user_id' 
                                GROUP BY md.periodo
                            ");

        return view('admin.movimientos.periodos')
									->with('datos', $datos)
									->with('user', $user);
    }

    public function proyeccion($tipo)//categ y medpag y tipgas
    {

		$titulo = NULL;
		
		if( $tipo == "categ" ){
			$titulo = "Categorías";
		}elseif( $tipo == "medpag" ){
			$titulo = "Medios de Pago";
		}elseif( $tipo == "tipgas" ){
			$titulo = "Tipo de Gastos";
		}		
		
        $user = Auth::user();
        $user_id = $user->id;
        
		if( $tipo == "medpag" ){
				
			$datos = DB::select("
				SELECT 
					medio_pagos.descripcion as descripcion
					,medio_pagos.id as id
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '0 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes0
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '1 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes1
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '2 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes2
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '3 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes3
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '4 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes4
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '5 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes5
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '6 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes6
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '7 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes7
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '8 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes8
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '9 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes9
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '10 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes10
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '11 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes11
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '12 MONTH', 'YYYY-MM-01')::date
						AND movimientos.medio_pago_id = medio_pagos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes12				 
				FROM medio_pagos
				WHERE medio_pagos.user_id = '$user_id'
				ORDER BY medio_pagos.descripcion ASC
			");
			
		}elseif( $tipo == "categ" ){

			$datos = DB::select("
				SELECT 
					categoria_gastos.descripcion as descripcion
					,categoria_gastos.id as id
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '0 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes0
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '1 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes1
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '2 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes2
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '3 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes3
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '4 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes4
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '5 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes5
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '6 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes6
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '7 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes7			
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '8 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes8
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '9 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes9
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '10 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes10
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '11 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes11
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '12 MONTH', 'YYYY-MM-01')::date
						AND movimientos.categoria_gasto_id = categoria_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes12			 
				FROM categoria_gastos
				WHERE categoria_gastos.user_id = '$user_id'
				ORDER BY categoria_gastos.descripcion ASC
			");		

		}elseif( $tipo == "tipgas" ){

			$datos = DB::select("
				SELECT 
					tipo_gastos.descripcion as descripcion
					,tipo_gastos.id as id
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '0 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes0
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '1 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes1
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '2 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes2
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '3 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes3
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '4 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes4
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '5 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes5
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '6 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes6
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '7 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes7			
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '8 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes8
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '9 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes9
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '10 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes10
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '11 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes11
					,(SELECT 
							SUM(movimiento_detalles.total) 
						FROM movimiento_detalles 
						LEFT JOIN movimientos ON(movimientos.id = movimiento_detalles.movimiento_id)
						WHERE movimiento_detalles.periodo = TO_CHAR(CURRENT_DATE + INTERVAL '12 MONTH', 'YYYY-MM-01')::date
						AND movimientos.tipo_gasto_id = tipo_gastos.id
						AND movimiento_detalles.estado_id IN(1, 3, 4)
						AND movimiento_detalles.user_id = '$user_id'
					) as mes12				 
				FROM tipo_gastos
				WHERE tipo_gastos.user_id = '$user_id'
				ORDER BY tipo_gastos.descripcion ASC
			");	
			
		}

        return view('admin.movimientos.proyeccion')
						->with('datos', $datos)
						->with('user', $user)
						->with('titulo', $titulo)
						->with('tipo', $tipo);
    }

    public function compartidos()
    {

        $user = Auth::user();

        $user_id = $user->id;

        $userAcceso = UserAcceso::where("user_invitado_id", "=", $user_id)->first();

        $campo = "user2_monto";

        if( $userAcceso ){


        $campo = $userAcceso->campo;
        $user_origen = $userAcceso->user_id;

        $datoDetalles = MovimientoDetalle::leftJoin("movimientos", "movimientos.id", "movimiento_detalles.movimiento_id")
                        ->leftJoin("estados", "estados.id", "movimiento_detalles.estado_id")
                        ->select(
                                    "movimiento_detalles.*"
                                    ,"movimientos.descripcion"
                                    ,"estados.descripcion as estado_descripcion"
                                )
                        ->where("movimiento_detalles.user_id", "=", $user_origen)
                        ->where("movimiento_detalles.$campo", ">", 0)
                        ->where("movimiento_detalles.periodo", "=", "2021-06-01")
						->where("movimiento_detalles.estado_id", "!=", 2)
                        ->get();
        }else{
            
            $datoDetalles = array();

        }
        return view('admin.movimientos.compartidos')
                    ->with('datoDetalles', $datoDetalles)
                    ->with('user', $user)
                    ->with('campo', $campo);
    }    

    public function exportar()
    {

        $user = Auth::user();

        return view('admin.movimientos.exportar');

    }

    public function exportarExcel()
    {
    
        $request = Request()->all();
        $extension = ".xlsx";
        $informe = $request['informe'];
        $archivo = $request['archivo'];
        $Archivo = (empty($archivo)) ? "InformeDefault".$extension : $archivo.$extension;

        if( $informe == "movimientos" ){

            return Excel::download(new \App\Exports\DetalleMovimientoExport($request), $Archivo);

        }elseif( $informe == "ingresos" ){

            return Excel::download(new \App\Exports\DetalleIngresosExport($request), $Archivo);            

        }


    
    }
	
}
