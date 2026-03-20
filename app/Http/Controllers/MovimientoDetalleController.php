<?php

namespace App\Http\Controllers;

use App\Http\Helpers;
use App\Models\Movimiento;
use App\Models\MovimientoDetalle;
use App\Models\Estado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\MovimientoDetalleRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class MovimientoDetalleController extends Controller
{

    public function show($id)
    {
        $user = Auth::user();

        $mesActual = date("Y-m-01", time());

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
                        ->where("movimientos.id", "=", $id)
						->where("movimientos.estado_id", "!=", 2)
                        ->first();

        $datoDetalles = MovimientoDetalle::where("movimiento_detalles.user_id", "=", $user->id)
                            ->where("movimiento_detalles.movimiento_id", "=", $id)
                            ->where("movimiento_detalles.periodo", ">=", $mesActual)
							->where("movimiento_detalles.estado_id", "!=", 2)
                            ->get();                        

        return view('admin.movimientodetalles.index')
                        ->with('datos', $datos)
                        ->with('user', $user)
                        ->with('datoDetalles', $datoDetalles)
                        ->with('mesActual', $mesActual);
    }

    public function edit($id, $idDet, $estado)
    {
        $user = Auth::user();

        $mesActual = date("Y-m-01", time());

        $estado = $estado;

        $estados = Estado::get();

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
                        ->where("movimientos.id", "=", $id)
						->where("movimientos.estado_id", "!=", 2)
                        ->first();

        $datoDetalles = MovimientoDetalle::where("movimiento_detalles.user_id", "=", $user->id)
                            ->where("movimiento_detalles.movimiento_id", "=", $id)
                            ->where("movimiento_detalles.id", ">=", $idDet)
							->where("movimiento_detalles.estado_id", "!=", 2)
                            ->first();

        return view('admin.movimientodetalles.edit')
                        ->with('dato', $datos)
                        ->with('user', $user)
                        ->with('datoDetalles', $datoDetalles)
                        ->with('estados', $estados)
                        ->with('estado', $estado);
    }

    public function update(Request $request)
    {

                $montoCuota = $request['total'];
				$observacion = $request['observacion'];
                $estado = $request['estado'];
                $periodo = $request['periodo'];

                $user1_porcentaje = $request['user1_porcentaje'];
                $user1_monto = Helpers::distruyeGasto($montoCuota, $user1_porcentaje, true);

                $user2_porcentaje = $request['user2_porcentaje'];
                $user2_monto = Helpers::distruyeGasto($montoCuota, $user2_porcentaje, true);

                $user3_porcentaje = $request['user3_porcentaje'];
                $user3_monto = Helpers::distruyeGasto($montoCuota, $user3_porcentaje, true);

                $user4_porcentaje = $request['user4_porcentaje'];
                $user4_monto = Helpers::distruyeGasto($montoCuota, $user4_porcentaje, true);

                $user5_porcentaje = $request['user5_porcentaje'];
                $user5_monto = Helpers::distruyeGasto($montoCuota, $user5_porcentaje, true);

                MovimientoDetalle::where("id", $request['id'])->update([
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
                    'estado_id' => $request['estado_id'],
                    'updated_at' => NOW(),
					'observacion' => $observacion
                ]);

            Session::flash('mensaje','Se ha modificado el Detalle de Movimiento: ' . ucwords($request['total']));
            //return redirect()->back();
            return redirect('movimientodetalles/mes/'.$periodo.'/'.$estado); 
    }

    public function mes($periodo, $estado)
    {

        $user = Auth::user();

        $operador = ($estado == 0) ? "!=": "=";
        $estado = ($estado == 0) ? 0 : $estado;

        $datoDetalles = MovimientoDetalle::leftJoin("estados", "estados.id", "movimiento_detalles.estado_id")
                            ->leftJoin("movimientos", "movimientos.id", "movimiento_detalles.movimiento_id")
                            ->leftJoin("categoria_gastos", "categoria_gastos.id", "movimientos.categoria_gasto_id")
                            ->leftJoin("tipo_gastos", "tipo_gastos.id", "movimientos.tipo_gasto_id")
							->leftJoin("medio_pagos", "medio_pagos.id", "movimientos.medio_pago_id")
                            ->select(
                                        "movimiento_detalles.*"
                                        ,"estados.descripcion as estado_descripcion"
                                        ,DB::Raw("CONCAT(movimientos.descripcion, COALESCE(CONCAT(' | ', movimiento_detalles.observacion), '')) as movimiento_descripcion")                                        
                                        ,"categoria_gastos.descripcion as categoria_gasto_descripcion"
                                        ,"tipo_gastos.descripcion as tipo_gasto_descripcion"
										,"medio_pagos.descripcion as medio_pago_descripcion"
                                    )
                            ->where("movimiento_detalles.user_id", "=", $user->id)
                            ->where("movimiento_detalles.periodo", "=", $periodo)
							->where("movimiento_detalles.estado_id", $operador, $estado)
							->where("movimientos.estado_id", "!=", 2)
							->get();

        return view('admin.movimientodetalles.mes')
                    ->with('datoDetalles', $datoDetalles)
                    ->with('user', $user)
                    ->with('periodo', $periodo)
                    ->with('estado', $estado);
    }

    public function detalle($id, $tipo, $periodo)
    {

        $estado = 0;
        $user = Auth::user();

		if($tipo == "tipgas"){

			$datoDetalles = MovimientoDetalle::leftJoin("estados", "estados.id", "movimiento_detalles.estado_id")
								->leftJoin("movimientos", "movimientos.id", "movimiento_detalles.movimiento_id")
								->leftJoin("categoria_gastos", "categoria_gastos.id", "movimientos.categoria_gasto_id")
								->leftJoin("tipo_gastos", "tipo_gastos.id", "movimientos.tipo_gasto_id")
								->leftJoin("medio_pagos", "medio_pagos.id", "movimientos.medio_pago_id")
								->select(
											"movimiento_detalles.*"
											,"estados.descripcion as estado_descripcion"
											,"movimientos.descripcion as movimiento_descripcion"
											,"categoria_gastos.descripcion as categoria_gasto_descripcion"
											,"tipo_gastos.descripcion as tipo_gasto_descripcion"
											,"medio_pagos.descripcion as medio_pago_descripcion"
										)
								->where("movimiento_detalles.user_id", "=", $user->id)
								->where("movimiento_detalles.periodo", "=", $periodo)
								->where("movimiento_detalles.estado_id", "!=", 2)
								->where("movimientos.tipo_gasto_id", "=", $id)
								->where("movimientos.estado_id", "!=", 2)
								->get();

		}elseif($tipo == "categ"){

			$datoDetalles = MovimientoDetalle::leftJoin("estados", "estados.id", "movimiento_detalles.estado_id")
								->leftJoin("movimientos", "movimientos.id", "movimiento_detalles.movimiento_id")
								->leftJoin("categoria_gastos", "categoria_gastos.id", "movimientos.categoria_gasto_id")
								->leftJoin("tipo_gastos", "tipo_gastos.id", "movimientos.tipo_gasto_id")
								->leftJoin("medio_pagos", "medio_pagos.id", "movimientos.medio_pago_id")
								->select(
											"movimiento_detalles.*"
											,"estados.descripcion as estado_descripcion"
											,"movimientos.descripcion as movimiento_descripcion"
											,"categoria_gastos.descripcion as categoria_gasto_descripcion"
											,"tipo_gastos.descripcion as tipo_gasto_descripcion"
											,"medio_pagos.descripcion as medio_pago_descripcion"
										)
								->where("movimiento_detalles.user_id", "=", $user->id)
								->where("movimiento_detalles.periodo", "=", $periodo)
								->where("movimiento_detalles.estado_id", "!=", 2)
								->where("movimientos.categoria_gasto_id", "=", $id)
								->where("movimientos.estado_id", "!=", 2)
								->get();
					
		}elseif($tipo == "medpag"){

			$datoDetalles = MovimientoDetalle::leftJoin("estados", "estados.id", "movimiento_detalles.estado_id")
								->leftJoin("movimientos", "movimientos.id", "movimiento_detalles.movimiento_id")
								->leftJoin("categoria_gastos", "categoria_gastos.id", "movimientos.categoria_gasto_id")
								->leftJoin("tipo_gastos", "tipo_gastos.id", "movimientos.tipo_gasto_id")
								->leftJoin("medio_pagos", "medio_pagos.id", "movimientos.medio_pago_id")
								->select(
											"movimiento_detalles.*"
											,"estados.descripcion as estado_descripcion"
											,"movimientos.descripcion as movimiento_descripcion"
											,"categoria_gastos.descripcion as categoria_gasto_descripcion"
											,"tipo_gastos.descripcion as tipo_gasto_descripcion"
											,"medio_pagos.descripcion as medio_pago_descripcion"
										)
								->where("movimiento_detalles.user_id", "=", $user->id)
								->where("movimiento_detalles.periodo", "=", $periodo)
								->where("movimiento_detalles.estado_id", "!=", 2)
								->where("movimientos.medio_pago_id", "=", $id)
								->where("movimientos.estado_id", "!=", 2)
								->get();
			
		}

        return view('admin.movimientodetalles.mes')
                    ->with('datoDetalles', $datoDetalles)
                    ->with('user', $user)
                    ->with('periodo', $periodo)
                    ->with('estado', $estado);
		
    }
	
    public function mesResumen($periodo)
    {

        $user = Auth::user();
        $user_id = $user->id;

        $datos = DB::select("
                              SELECT 
                                 medio_pagos.descripcion as descripcion
                                ,SUM(movimiento_detalles.total) as total
                                ,SUM(movimiento_detalles.user1_monto) as user1
                                ,SUM(movimiento_detalles.user2_monto) as user2
                                ,SUM(movimiento_detalles.user3_monto) as user3
                                ,SUM(movimiento_detalles.user4_monto) as user4
                                ,SUM(movimiento_detalles.user5_monto) as user5
                                FROM movimiento_detalles
                                LEFT JOIN movimientos ON(movimiento_detalles.movimiento_id = movimientos.id )
                                LEFT JOIN medio_pagos ON(movimientos.medio_pago_id = medio_pagos.id )
                                WHERE movimiento_detalles.periodo = '$periodo'
                                AND movimiento_detalles.user_id = '$user_id'
								AND movimiento_detalles.estado_id != 2
                                GROUP BY medio_pagos.descripcion
                            ");

        $categorias = DB::select("
                                SELECT 
                                categoria_gastos.descripcion as descripcion 
                                ,SUM(movimiento_detalles.total) as total 
                                ,SUM(movimiento_detalles.user1_monto) as user1 
                                ,SUM(movimiento_detalles.user2_monto) as user2 
                                ,SUM(movimiento_detalles.user3_monto) as user3 
                                ,SUM(movimiento_detalles.user4_monto) as user4 
                                ,SUM(movimiento_detalles.user5_monto) as user5 
                                FROM movimiento_detalles 
                                LEFT JOIN movimientos ON(movimiento_detalles.movimiento_id = movimientos.id ) 
                                LEFT JOIN categoria_gastos ON(movimientos.categoria_gasto_id = categoria_gastos.id ) 
                                WHERE movimiento_detalles.periodo = '$periodo' 
                                AND movimiento_detalles.user_id =  '$user_id'
								AND movimiento_detalles.estado_id != 2
                                GROUP BY categoria_gastos.descripcion
                            ");

        $tipos = DB::select("
                                SELECT 
                                tipo_gastos.descripcion as descripcion 
                                ,SUM(movimiento_detalles.total) as total 
                                ,SUM(movimiento_detalles.user1_monto) as user1 
                                ,SUM(movimiento_detalles.user2_monto) as user2 
                                ,SUM(movimiento_detalles.user3_monto) as user3 
                                ,SUM(movimiento_detalles.user4_monto) as user4 
                                ,SUM(movimiento_detalles.user5_monto) as user5 
                                FROM movimiento_detalles 
                                LEFT JOIN movimientos ON(movimiento_detalles.movimiento_id = movimientos.id ) 
                                LEFT JOIN tipo_gastos ON(movimientos.tipo_gasto_id = tipo_gastos.id ) 
                                WHERE movimiento_detalles.periodo = '$periodo'
                                AND movimiento_detalles.user_id = '$user_id' 
								AND movimiento_detalles.estado_id != 2
                                GROUP BY tipo_gastos.descripcion
                            ");        

        return view('admin.movimientodetalles.resumenes')
                    ->with('datos', $datos)
                    ->with('categorias', $categorias)
                    ->with('tipos', $tipos)
                    ->with('user', $user)
                    ->with('periodo', $periodo);
    }

    public function mesEstado($estado, $periodo)
    {

        $user = Auth::user();
        $user_id = $user->id;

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
							LEFT JOIN movimientos ON( movimientos.id = movimiento_detalles.movimiento_id ) 
							LEFT JOIN medio_pagos ON( medio_pagos.id = movimientos.medio_pago_id )
							WHERE movimiento_detalles.periodo = '$periodo' 
							AND movimiento_detalles.estado_id = '$estado'
							AND movimiento_detalles.user_id = '$user_id'
							GROUP BY medio_pagos.descripcion, medio_pagos.id
							ORDER BY medio_pagos.descripcion ASC
                           ");

        return view('admin.movimientodetalles.mesestado')
                    ->with('datos', $datos)
					->with('periodo', $periodo);
    }

    public function mesEstadoDetalle($estado, $MedioPago, $periodo)
    {

        $user = Auth::user();
        $user_id = $user->id;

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
							LEFT JOIN movimientos ON( movimientos.id = movimiento_detalles.movimiento_id ) 
							LEFT JOIN medio_pagos ON( medio_pagos.id = movimientos.medio_pago_id )
							WHERE movimiento_detalles.periodo = '$periodo' 
							AND movimiento_detalles.estado_id = '$estado'
							AND medio_pagos.id = '$MedioPago'
							AND movimiento_detalles.user_id = '$user_id'
							ORDER BY movimientos.descripcion ASC
                           ");

        return view('admin.movimientodetalles.mesestadodetalle')
                    ->with('datos', $datos)
					->with('periodo', $periodo);
    }	

    public function agregar($id)
    {
        $user = Auth::user();

        $estados = Estado::orderBy("descripcion", "asc")->get();
		
		$movimiento = Movimiento::where("id", "=", $id)->first();

        return view('admin.movimientodetalles.agregar')
                    ->with('user', $user)
                    ->with('estados', $estados)
					->with('movimiento', $movimiento);
    }

    public function storeAgregar(MovimientoDetalleRequest $request)
    {
		
		
            $montoCuota = $request['total'];
            
            $plazo = $request['plazo'];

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
                    'movimiento_id' => $request['movimiento_id'],
                    'estado_id' => $request['estado_id'],
                    'user_id' => $request['user_id'],
                    'created_at' => NOW(),
                    'updated_at' => NOW()              
                ]);
            
            }
            
            Session::flash('mensaje','Se han agregado nuevos movimientos para: ' . ucwords($request['descripcion']));
            return redirect('movimientodetalles/show/'.$request['movimiento_id']);            
    }


    public function modificar(MovimientoDetalleRequest $request)
    {
        $user = Auth::user();


		if( empty($request['IdDetMov']) ){

            Session::flash('mensajeErr','Debes seleccionar a lo menos un Detalle de Movimiento');
            return redirect('movimientodetalles/show/'.$request['movimiento_id']); 

		}else{			

		$movimientosDetalles = MovimientoDetalle::whereIn("id", $request['IdDetMov'])->get();

        $estados = Estado::orderBy("descripcion", "asc")->get();
	
		$movimiento = Movimiento::where("id", "=", $request['movimiento_id'])->first();

        return view('admin.movimientodetalles.modificar')
                    ->with('user', $user)
                    ->with('estados', $estados)
					->with('datos', $movimiento)
					->with('datoDetalles', $movimientosDetalles);
					
		}

    }

    public function updateModificar(Request $request)
    {

			for( $m = 0 ; $m < count($request['IdDetMov']) ; $m++ ){
	
                $montoCuota = $request['total'][$m];
				
                $user1_porcentaje = $request['user1_porcentaje'][$m];
                $user1_monto = Helpers::distruyeGasto($montoCuota, $user1_porcentaje, true);

                $user2_porcentaje = $request['user2_porcentaje'][$m];
                $user2_monto = Helpers::distruyeGasto($montoCuota, $user2_porcentaje, true);

                $user3_porcentaje = $request['user3_porcentaje'][$m];
                $user3_monto = Helpers::distruyeGasto($montoCuota, $user3_porcentaje, true);

                $user4_porcentaje = $request['user4_porcentaje'][$m];
                $user4_monto = Helpers::distruyeGasto($montoCuota, $user4_porcentaje, true);

                $user5_porcentaje = $request['user5_porcentaje'][$m];
                $user5_monto = Helpers::distruyeGasto($montoCuota, $user5_porcentaje, true);

                MovimientoDetalle::where("id", $request['IdDetMov'][$m])->update([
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
                    //'estado_id' => $request['estado_id'],
                    'updated_at' => NOW()
                ]);

			}
			
            Session::flash('mensaje','Se han modificado los Detalles de Movimientos: ' . ucwords($request['descripcion']));
            return redirect('movimientodetalles/show/'.$request['movimiento_id']); 
    }

}
