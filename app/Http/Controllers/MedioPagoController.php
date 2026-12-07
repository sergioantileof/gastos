<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\MedioPago;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validations\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\MedioPagoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class MedioPagoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $user = Auth::user();
        
        $datos = MedioPago::where("user_id", "=", $user->id)->get();

        return view('admin.mediopagos.index')->with('datos', $datos)->with('user', $user);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user = Auth::user();

        return view('admin.mediopagos.create')->with('user', $user);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MedioPagoRequest $request)
    {
            MedioPago::insert([
                'descripcion' => $request['descripcion'],
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'estado_id' => $request['estado_id'],
                'user_id' => Auth::id(),
                'created_at' => date('Y-m-d H:i_s'),
                'updated_at' => date('Y-m-d H:i_s')               
            ]);
            
            Session::flash('mensaje','Se ha agregado un nuevo Medio Pagos: ' . ucwords($request['descripcion']));
            return redirect('mediopagos');            
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {

        $user = Auth::user();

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

        $user = Auth::user();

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
            $afectados = MedioPago::where('id', $request['id'])->where('user_id', Auth::id())->update([
                'descripcion' => $request['descripcion'],
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'estado_id' => $request['estado_id'],
                'updated_at' => NOW()
            ]);
            abort_if($afectados === 0, 404);
            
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