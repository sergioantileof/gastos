<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Saldo;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validations\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\SaldoRequest;
use Illuminate\Support\Facades\Session;

class SaldoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $user = \Auth::user();
        
        $datos = Saldo::leftJoin("instituciones", "instituciones.id", "saldos.institucion_id")
                        ->leftJoin("estados", "estados.id", "saldos.estado_id")
                        ->select(
                                    "saldos.*"
                                    ,"instituciones.descripcion as institucion_descripcion"
                                    ,"estados.descripcion as estado_descripcion"
                                )
                        ->where("saldos.user_id", "=", $user->id)
                        ->get();

        return view('admin.saldos.index')->with('datos', $datos)->with('user', $user);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = \Auth::user();

        return view('admin.saldos.create')->with('user', $user);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(SaldoRequest $request)
    {


        $diferencia = 0;
        $variacion = 0;
        $monto = $request['monto'];
        
        $saldo = Saldo::orderBy("fecha", "desc")->limit(1)->first();

        //dd($saldo);

        if( $saldo ){

            $montoAnterior = $saldo->monto;

            $diferencia = ceil($monto - $montoAnterior);
            $variacion = round($diferencia / $montoAnterior, 4);
        
        }

            Saldo::insert([
                'fecha' => $request['fecha'],
                'descripcion' => $request['descripcion'],
                'institucion_id' => $request['institucion_id'],
                'user_id' => $request['user_id'],
                'estado_id' => $request['estado_id'],
                'monto' => $request['monto'],
                'diferencia' => $diferencia,
                'variacion' => $variacion,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')               
            ]);
            
            Session::flash('mensaje','Se ha agregado un nuevo Saldo: ' . ucwords($request['monto']));
            return redirect('saldos');            
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {

        $user = \Auth::user();

        $dato = MedioPago::where("user_id", "=", $user->id)->where("slug", "=", $slug)->first();

        return view('admin.mediopagos.show')->with('dato', $dato)->with('user', $user);        

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit($slug)
    {

        $user = \Auth::user();

        $dato = MedioPago::where("user_id", "=", $user->id)->where("slug", "=", $slug)->first();

        return view('admin.mediopagos.edit')->with('dato', $dato)->with('user', $user);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(MedioPagoRequest $request)
    {
            MedioPago::where('id', $request['id'])->update([
                'descripcion' => $request['descripcion'],
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'estado_id' => $request['estado_id'],
                'updated_at' => NOW()
            ]);
            
            Session::flash('mensaje','Se ha modificado el Medio Pago: ' . ucwords($request['descripcion']));
            return redirect('mediopagos');  
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
