<?php

namespace App\Http\Controllers;

use Validator;
use App\Models\Compra;
use App\Models\CompraDetalle;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validations\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\EstadoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CompraDetalleController extends Controller
{
    public function create($id)
    {

        $comprasDetalles = CompraDetalle::where("compra_id", "=", $id)->get();
        return view('admin.comprasDetalles.create')
                                ->with('id', $id)
                                ->with('comprasDetalles', $comprasDetalles);

    }

    public function store(Request $request)
    {

            $compra_id = $request['compra_id'];
            $compra = Compra::where("id", "=", $compra_id)->first();

            $id = $request['id'];
            $producto_id = $request['producto_id'];
            $cantidad = $request['cantidad'];
            $precio = $request['precio'];
            $total = $request['total'];

            for( $i = 0 ; $i < count($producto_id) ; $i++){

                if( !empty($producto_id[$i]) && !empty($cantidad[$i]) && !empty($precio[$i]) && !empty($total[$i])){
                    
                    if( $id[$i] == 0 ){
                    
                        CompraDetalle::insert([
                            'fecha' => $compra->fecha,
                            'compra_id' => $compra->id,
                            'producto_id' => $producto_id[$i],
                            'cantidad' => $cantidad[$i],
                            'precio' => $precio[$i],
                            'total' => $total[$i],
                            'estado_id' => $request['estado_id'],
                            'user_id' => $request['user_id'],
                            'created_at' => now(),
                            'updated_at' => now()               
                        ]);
                    
                    }elseif( $id[$i] > 0 ){

                        CompraDetalle::where('id', $id[$i])->update([
                            'producto_id' => $producto_id[$i],
                            'cantidad' => $cantidad[$i],
                            'precio' => $precio[$i],
                            'total' => $total[$i],
                            'updated_at' => now()  
                        ]);

                    }

                }
            }

            $totalCompra = CompraDetalle::where("compra_id", "=", $compra_id)
                                ->select(DB::Raw("SUM(total) as total"))
                                ->first();

            Compra::where('id', $compra_id)->update([
                'total' => $totalCompra->total,
                'updated_at' => NOW()
            ]);
            
            Session::flash('mensaje','Se han agregado productos a la Compra: ' . $compra_id);
            return redirect('compras');            
    }

    public function copiar($id)
    {

        $compra = Compra::where("id", "=", $id)->first();
        $comprasDetalles = CompraDetalle::where("compra_id", "=", $id)->get();
        return view('admin.comprasDetalles.copiar')
                                ->with('compra', $compra)
                                ->with('comprasDetalles', $comprasDetalles);

    }

    public function storeCopiar(Request $request)
    {

           

            $compraNueva = Compra::create([
                'fecha' => $request['fecha'],
                'proveedor_id' => $request['proveedor_id'],
                'estado_id' => $request['estado_id'],
                'user_id' => $request['user_id'],
                'created_at' => now(),
                'updated_at' => now()               
            ]);

            $compra_id = $compraNueva->id;
            $compra = Compra::where("id", "=", $compra_id)->first();

            $id = $request['id'];
            $producto_id = $request['producto_id'];
            $cantidad = $request['cantidad'];
            $precio = $request['precio'];
            $total = $request['total'];

            for( $i = 0 ; $i < count($producto_id) ; $i++){

                if( !empty($producto_id[$i]) && !empty($cantidad[$i]) && !empty($precio[$i]) && !empty($total[$i])){
                    
                    if( $id[$i] == 0 ){
                    
                        CompraDetalle::insert([
                            'fecha' => $compra->fecha,
                            'compra_id' => $compra->id,
                            'producto_id' => $producto_id[$i],
                            'cantidad' => $cantidad[$i],
                            'precio' => $precio[$i],
                            'total' => $total[$i],
                            'estado_id' => $request['estado_id'],
                            'user_id' => $request['user_id'],
                            'created_at' => now(),
                            'updated_at' => now()               
                        ]);
                    
                    }elseif( $id[$i] > 0 ){

                        CompraDetalle::where('id', $id[$i])->update([
                            'producto_id' => $producto_id[$i],
                            'cantidad' => $cantidad[$i],
                            'precio' => $precio[$i],
                            'total' => $total[$i],
                            'updated_at' => now()  
                        ]);

                    }

                }
            }

            $totalCompra = CompraDetalle::where("compra_id", "=", $compra_id)
                                ->select(DB::Raw("SUM(total) as total"))
                                ->first();

            Compra::where('id', $compra_id)->update([
                'total' => $totalCompra->total,
                'updated_at' => NOW()
            ]);
            
            Session::flash('mensaje','Se han agregado productos a la Compra: ' . $compra_id);
            return redirect('compras');            
    }
}
