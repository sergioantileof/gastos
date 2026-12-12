<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\TipoGasto;
use App\Models\CategoriaGasto;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validations\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\CategoriaGastoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CategoriaGastoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $user = Auth::user();
        
        $datos = CategoriaGasto::with('tipoGasto:id,descripcion')
                    ->where("user_id", "=", $user->id)
                    ->orderBy('descripcion')
                    ->get();

        return view('admin.categoriagastos.index')
                    ->with('datos', $datos)
                    ->with('user', $user);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
        $user = Auth::user();

        return view('admin.categoriagastos.create')
                    ->with('tipoGastos', $this->tipoGastos($user->id))
                    // Permite llegar desde un tipo: categoriagastos/create?tipo=3
                    ->with('tipoInicial', request()->integer('tipo') ?: null)
                    ->with('user', $user);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CategoriaGastoRequest $request)
    {
            CategoriaGasto::insert([
                'descripcion' => $request['descripcion'],
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'tipo_gasto_id' => $request['tipo_gasto_id'],
                'estado_id' => $request['estado_id'],
                'user_id' => Auth::id(),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')               
            ]);
            
            Session::flash('mensaje','Se ha agregado un nuevo Categoría Gasto: ' . ucwords($request['descripcion']));
            return redirect('categoriagastos');            
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {

        $user = Auth::user();

        $dato = CategoriaGasto::with('tipoGasto:id,descripcion,slug')
                    ->where("user_id", "=", $user->id)->where("slug", "=", $slug)->firstOrFail();

        return view('admin.categoriagastos.show')->with('dato', $dato)->with('user', $user);        

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit($slug)
    {

        $user = Auth::user();

        $dato = CategoriaGasto::where("user_id", "=", $user->id)->where("slug", "=", $slug)->firstOrFail();

        return view('admin.categoriagastos.edit')
                    ->with('dato', $dato)
                    ->with('tipoGastos', $this->tipoGastos($user->id))
                    ->with('user', $user);

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(CategoriaGastoRequest $request)
    {
            $afectados = CategoriaGasto::where('id', $request['id'])->where('user_id', Auth::id())->update([
                'descripcion' => $request['descripcion'],
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'tipo_gasto_id' => $request['tipo_gasto_id'],
                'estado_id' => $request['estado_id'],
                'updated_at' => NOW()
            ]);
            abort_if($afectados === 0, 404);
            
            Session::flash('mensaje','Se ha modificado el Categoría Gasto: ' . ucwords($request['descripcion']));
            return redirect('categoriagastos');  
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

    private function tipoGastos(int $userId)
    {
        return TipoGasto::where('user_id', $userId)->orderBy('descripcion')->get(['id', 'descripcion']);
    }
}
