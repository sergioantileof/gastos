<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validations\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\EstadoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ProductoController extends Controller
{
    public function index()
    {
        
        $userOnline = Auth::user();
        $productos = Producto::leftJoin("proveedores", "proveedores.id", "productos.proveedor_id")
                                ->leftJoin("categorias", "categorias.id", "productos.categoria_id")
                                ->leftJoin("estados", "estados.id", "productos.estado_id")
                                ->select(
                                    "productos.id"
                                    ,"productos.slug"
                                    ,"productos.descripcion"
                                    ,"productos.precio"
                                    ,"proveedores.descripcion as proveedor"
                                    ,"categorias.descripcion as categoria"
                                    ,"estados.descripcion as estado"
                                )
                                ->where("productos.user_id", "=", $userOnline->id)->get();

        return view('admin.productos.index')->with('datos', $productos);
    }

    public function create()
    {
        return view('admin.productos.create');
    }

    public function store(EstadoRequest $request)
    {
            Producto::insert([
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'descripcion' => $request['descripcion'],
                'categoria_id' => $request['categoria_id'],
                'proveedor_id' => $request['proveedor_id'],
                'precio' => $request['precio'],
                'estado_id' => $request['estado_id'],
                'user_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now()               
            ]);
            
            Session::flash('mensaje','Se ha agregado un nuevo producto: '. ucwords($request['descripcion']));
            return redirect('productos');            
    }

    public function edit($slug)
    {
        $producto = Producto::where("user_id", Auth::id())->where("slug", "=", $slug)->firstOrFail();

        return view('admin.productos.edit')->with('dato', $producto);        
    }

    public function update(EstadoRequest $request)
    {
            $afectados = Producto::where('id', $request['id'])->where('user_id', Auth::id())->update([
                'slug' => str_replace(" ", "-", $request['descripcion']),
                'descripcion' => $request['descripcion'],
                'categoria_id' => $request['categoria_id'],
                'proveedor_id' => $request['proveedor_id'],
                'precio' => $request['precio'],
                'estado_id' => $request['estado_id'],
                'updated_at' => now() 
            ]);
            abort_if($afectados === 0, 404);
            
            Session::flash('mensaje','Se ha modificado el Producto: ' . ucwords($request['descripcion']));
            return redirect('productos');  
    }
}
