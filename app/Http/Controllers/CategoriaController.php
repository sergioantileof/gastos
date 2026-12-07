<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validations\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\EstadoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CategoriaController extends Controller
{
    public function index()
    {
        
        $userOnline = Auth::user();
        $categorias = Categoria::leftJoin("estados", "estados.id", "categorias.estado_id")
                                ->select(
                                     "categorias.id"
                                    ,"categorias.slug"
                                    ,"categorias.descripcion"
                                    ,"categorias.estado_id"
                                    ,"categorias.updated_at"
                                    ,"estados.descripcion as estado"
                                )
                                ->where("categorias.user_id", "=", $userOnline->id)->get();

        return view('admin.categorias.index')->with('datos', $categorias);
    }

    public function create()
    {
        return view('admin.categorias.create');
    }

    public function store(EstadoRequest $request)
    {
            Categoria::insert([
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'descripcion' => $request['descripcion'],
                'estado_id' => $request['estado_id'],
                'user_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now()               
            ]);
            
            Session::flash('mensaje','Se ha agregado un nuevo Categoría: '. ucwords($request['descripcion']));
            return redirect('categorias');            
    }

    /** La ruta categorias/show/{slug} existía pero el método no. */
    public function show($slug)
    {
        $categoria = Categoria::where("user_id", Auth::id())->where("slug", "=", $slug)->firstOrFail();

        return view('admin.categorias.show')->with('dato', $categoria);
    }

    public function edit($slug)
    {
        $categoria = Categoria::where("user_id", Auth::id())->where("slug", "=", $slug)->firstOrFail();

        return view('admin.categorias.edit')->with('dato', $categoria);        
    }

    public function update(EstadoRequest $request)
    {
            $afectados = Categoria::where('id', $request['id'])->where('user_id', Auth::id())->update([
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'descripcion' => $request['descripcion'],
                'estado_id' => $request['estado_id'],
                'updated_at' => now() 
            ]);
            abort_if($afectados === 0, 404);
            
            Session::flash('mensaje','Se ha modificado el Categoría: ' . ucwords($request['descripcion']));
            return redirect('categorias');  
    }
}
