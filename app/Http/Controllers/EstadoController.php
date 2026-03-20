<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Estado;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validations\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\EstadoRequest;
use Illuminate\Support\Facades\Session;

class EstadoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        $estados = Estado::get();

        return view('admin.estados.index')->with('estados', $estados);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.estados.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(EstadoRequest $request)
    {
            Estado::insert([
                'descripcion' => $request['descripcion'],
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'created_at' => date('Y-m-d H:i_s'),
                'updated_at' => date('Y-m-d H:i_s')               
            ]);
            
            Session::flash('mensaje','Se ha agregado un nuevo Estado: ' . ucwords($request['descripcion']));
            return redirect('estados');            
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Estado  $estado
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        $estado = Estado::where("slug", "=", $slug)->first();

        return view('admin.estados.show')->with('estado', $estado); 
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Estado  $estado
     * @return \Illuminate\Http\Response
     */
    public function edit($slug)
    {
        $estado = Estado::where("slug", "=", $slug)->first();

        return view('admin.estados.edit')->with('estado', $estado);        
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Estado  $estado
     * @return \Illuminate\Http\Response
     */
    public function update(EstadoRequest $request)
    {
            Estado::where('id', $request['id'])->update([
                'descripcion' => $request['descripcion'],
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'updated_at' => NOW()
            ]);
            
            Session::flash('mensaje','Se ha modificado el Estado: ' . ucwords($request['descripcion']));
            return redirect('estados');  
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Estado  $estado
     * @return \Illuminate\Http\Response
     */
    public function destroy(Estado $estado)
    {
        //
    }
}
