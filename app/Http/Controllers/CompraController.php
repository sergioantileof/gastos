<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Compra;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validations\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\EstadoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CompraController extends Controller
{
    public function index()
    {
        
        $userOnline = Auth::user();
        $compras = Compra::leftJoin("proveedores", "proveedores.id", "compras.proveedor_id")
                                ->leftJoin("estados", "estados.id", "compras.estado_id")
                                ->select(
                                     "compras.id"
                                    ,"compras.fecha"
                                    ,"compras.total"
                                    ,"proveedores.descripcion as proveedor"
                                    ,"estados.descripcion as estado"
                                )
                                ->where("compras.user_id", "=", $userOnline->id)->get();

        return view('admin.compras.index')->with('datos', $compras);
    }

    public function create()
    {
        return view('admin.compras.create');
    }

    public function store(Request $request)
    {
            $request->validate([
                'fecha' => ['required', 'date'],
                'proveedor_id' => ['required', 'integer'],
                'estado_id' => ['required', 'integer', 'exists:estados,id'],
            ]);

            $compraId = Compra::insertGetId([
                'fecha' => $request['fecha'],
                'proveedor_id' => $request['proveedor_id'],
                'estado_id' => $request['estado_id'],
                'user_id' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Se va directo a agregar los productos de la compra.
            Session::flash('mensaje','Se ha creado la compra. Agrega sus productos.');
            return redirect('comprasDetalles/create/' . $compraId);            
    }
}
