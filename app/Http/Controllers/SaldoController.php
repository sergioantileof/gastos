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
use Illuminate\Support\Facades\Auth;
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

        $user = Auth::user();
        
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
        $user = Auth::user();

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
        
        // Último saldo DEL USUARIO (antes tomaba el de cualquier usuario).
        $saldo = Saldo::where("user_id", Auth::id())->orderBy("fecha", "desc")->first();

        //dd($saldo);

        if( $saldo ){

            $montoAnterior = $saldo->monto;

            $diferencia = ceil($monto - $montoAnterior);
            $variacion = ($montoAnterior != 0) ? round($diferencia / $montoAnterior, 4) : 0;
        
        }

            Saldo::insert([
                'fecha' => $request['fecha'],
                'descripcion' => $request['descripcion'],
                'institucion_id' => $request['institucion_id'],
                'user_id' => Auth::id(),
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

        $user = Auth::user();

        $dato = Saldo::where("user_id", "=", $user->id)->where("id", "=", $slug)->firstOrFail();

        return view('admin.saldos.show')->with('dato', $dato)->with('user', $user);        

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit($slug)
    {

        $user = Auth::user();

        $dato = Saldo::where("user_id", "=", $user->id)->where("id", "=", $slug)->firstOrFail();

        return view('admin.saldos.edit')->with('dato', $dato)->with('user', $user);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(SaldoRequest $request)
    {
            $afectados = Saldo::where('id', $request['id'])->where('user_id', Auth::id())->update([
                'fecha' => $request['fecha'],
                'descripcion' => $request['descripcion'],
                'institucion_id' => $request['institucion_id'],
                'estado_id' => $request['estado_id'],
                'monto' => $request['monto'],
                'updated_at' => NOW()
            ]);
            abort_if($afectados === 0, 404);

            Session::flash('mensaje','Se ha modificado el Saldo: ' . $request['monto']);
            return redirect('saldos');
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
