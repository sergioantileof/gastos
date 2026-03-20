<?php

namespace App\Http\Controllers;

use Validator;
use App\Http\Helpers;
use App\Models\Ingreso;
use App\Models\UserAcceso;
use App\Models\Estado;
use App\Models\TipoIngreso;
use App\Models\CategoriaGasto;
use App\Models\Proveedore;
use App\Models\MedioPago;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validations\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\IngresoRequest;
use Illuminate\Support\Facades\Session;


class IngresoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $user = \Auth::user();
        
        $datos = Ingreso::leftJoin("estados","estados.id","ingresos.estado_id")
                        ->leftJoin("tipo_ingresos","tipo_ingresos.id","ingresos.tipo_ingreso_id")
                        ->leftJoin("proveedores","proveedores.id","ingresos.proveedor_id")
                        ->select(
                                     "ingresos.*"
                                    ,"estados.descripcion as estado_descripcion"
                                    ,"tipo_ingresos.descripcion as tipo_gasto_descripcion"
                                    ,"proveedores.descripcion as proveedor_descripcion"
                                )
                        ->where("ingresos.user_id", "=", $user->id)
                        ->where("ingresos.periodo_inicio", ">=", DB::Raw("DATE_FORMAT(CURDATE(), '%Y-%m-01')"))
                        ->get();

        return view('admin.ingresos.index')->with('datos', $datos)->with('user', $user);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = \Auth::user();

        $estados = Estado::orderBy("descripcion", "asc")->get();
        $tipoIngresos = TipoIngreso::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();
        $proveedores = Proveedore::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();

        return view('admin.ingresos.create')
                    ->with('user', $user)
                    ->with('estados', $estados)
                    ->with('tipoIngresos', $tipoIngresos)
                    ->with('proveedores', $proveedores);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(IngresoRequest $request)
    {
		$plazo = ($request['plazo'] == 0) ? 24 : $request['plazo'];
		
        for( $m = 0 ; $m < $plazo ; $m++ ){
			
            Ingreso::insert([
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'descripcion' => $request['descripcion'],
                'estado_id' => $request['estado_id'],
                'user_id' => $request['user_id'],
                'tipo_ingreso_id' => $request['tipo_ingreso_id'],
                'proveedor_id' => $request['proveedor_id'],
                'periodo_inicio' => Helpers::addPeriodo($request['periodo_inicio'], $m),
                'total' => $request['total'],
                'created_at' => NOW(),
                'updated_at' => NOW()
            ]);
			
		}

            Session::flash('mensaje','Se ha agregado un nuevo Ingreso: ' . ucwords($request['descripcion']));
            return redirect('ingresos');            
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Ingreso  $ingreso
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $user = \Auth::user();

        $dato = Ingreso::where("user_id", "=", $user->id)->where("id", "=", $id)->first();

        return view('admin.ingresos.show')->with('dato', $dato)->with('user', $user);        

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Ingreso  $ingreso
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $user = \Auth::user();

        $dato = Ingreso::where("user_id", "=", $user->id)->where("id", "=", $id)->first();
        $estados = Estado::orderBy("descripcion", "asc")->get();
        $tipoIngresos = TipoIngreso::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();
        $proveedores = Proveedore::where("user_id", "=", $user->id)->orderBy("descripcion", "asc")->get();

        return view('admin.ingresos.edit')
                    ->with('dato', $dato)
                    ->with('user', $user)
                    ->with('estados', $estados)
                    ->with('tipoIngresos', $tipoIngresos)
                    ->with('proveedores', $proveedores);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Ingreso  $ingreso
     * @return \Illuminate\Http\Response
     */
    public function update(IngresoRequest $request)
    {
            Ingreso::where('id', $request['id'])->update([
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'descripcion' => $request['descripcion'],
                'estado_id' => $request['estado_id'],
                'tipo_ingreso_id' => $request['tipo_ingreso_id'],
                'proveedor_id' => $request['proveedor_id'],
                'periodo_inicio' => $request['periodo_inicio'],
                'total' => $request['total'],
                'updated_at' => NOW()
            ]);
            
            Session::flash('mensaje','Se ha modificado el Ingreso: ' . ucwords($request['descripcion']));
            return redirect('ingresos');  
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Ingreso  $ingreso
     * @return \Illuminate\Http\Response
     */
    public function destroy(Ingreso $ingreso)
    {
        //
    }
}
