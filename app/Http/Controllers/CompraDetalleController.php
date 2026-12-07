<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\CompraDetalle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CompraDetalleController extends Controller
{
    /**
     * Devuelve la compra solo si pertenece al usuario autenticado (404 si no).
     */
    private function compraDelUsuario($id): Compra
    {
        return Compra::where('user_id', Auth::id())->where('id', $id)->firstOrFail();
    }

    private function reglas(): array
    {
        return [
            'id' => ['required', 'array', 'max:200'],
            'id.*' => ['nullable', 'integer', 'min:0'],
            'producto_id' => ['required', 'array', 'max:200'],
            'producto_id.*' => ['nullable', 'integer'],
            'cantidad' => ['required', 'array'],
            'cantidad.*' => ['nullable', 'numeric', 'min:0'],
            'precio' => ['required', 'array'],
            'precio.*' => ['nullable', 'numeric', 'min:0'],
            'total' => ['required', 'array'],
            'total.*' => ['nullable', 'numeric', 'min:0'],
            'estado_id' => ['required', 'integer', 'exists:estados,id'],
        ];
    }

    public function create($id)
    {
        $compra = $this->compraDelUsuario($id);

        $comprasDetalles = CompraDetalle::where('compra_id', $compra->id)
                                ->where('user_id', Auth::id())
                                ->get();

        return view('admin.comprasDetalles.create')
                                ->with('id', $compra->id)
                                ->with('comprasDetalles', $comprasDetalles);
    }

    public function store(Request $request)
    {
        $request->validate($this->reglas() + ['compra_id' => ['required', 'integer']]);

        $compra = $this->compraDelUsuario($request['compra_id']);

        DB::transaction(fn () => $this->guardarDetalles($request, $compra));

        Session::flash('mensaje','Se han agregado productos a la Compra: ' . $compra->id);
        return redirect('compras');
    }

    public function copiar($id)
    {
        $compra = $this->compraDelUsuario($id);

        $comprasDetalles = CompraDetalle::where('compra_id', $compra->id)
                                ->where('user_id', Auth::id())
                                ->get();

        return view('admin.comprasDetalles.copiar')
                                ->with('compra', $compra)
                                ->with('comprasDetalles', $comprasDetalles);
    }

    public function storeCopiar(Request $request)
    {
        $request->validate($this->reglas() + [
            'fecha' => ['required', 'date'],
            'proveedor_id' => ['required', 'integer'],
        ]);

        $compra = DB::transaction(function () use ($request) {
            $compra = Compra::create([
                'fecha' => $request['fecha'],
                'proveedor_id' => $request['proveedor_id'],
                'estado_id' => $request['estado_id'],
                'user_id' => Auth::id(),
            ]);

            $this->guardarDetalles($request, $compra);

            return $compra;
        });

        Session::flash('mensaje','Se han agregado productos a la Compra: ' . $compra->id);
        return redirect('compras');
    }

    /**
     * Inserta las filas nuevas (id = 0), actualiza las existentes (solo si son
     * de esta compra y de este usuario) y recalcula el total de la compra.
     */
    private function guardarDetalles(Request $request, Compra $compra): void
    {
        $ids = $request['id'];
        $productos = $request['producto_id'];
        $cantidades = $request['cantidad'];
        $precios = $request['precio'];
        $totales = $request['total'];
        $ahora = now();
        $nuevas = [];

        for ($i = 0; $i < count($productos); $i++) {

            if (empty($productos[$i]) || empty($cantidades[$i]) || empty($precios[$i]) || empty($totales[$i])) {
                continue;
            }

            $idDetalle = (int) ($ids[$i] ?? 0);

            if ($idDetalle === 0) {
                $nuevas[] = [
                    'fecha' => $compra->fecha,
                    'compra_id' => $compra->id,
                    'producto_id' => $productos[$i],
                    'cantidad' => $cantidades[$i],
                    'precio' => $precios[$i],
                    'total' => $totales[$i],
                    'estado_id' => $request['estado_id'],
                    'user_id' => Auth::id(),
                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ];
            } else {
                CompraDetalle::where('id', $idDetalle)
                    ->where('compra_id', $compra->id)
                    ->where('user_id', Auth::id())
                    ->update([
                        'producto_id' => $productos[$i],
                        'cantidad' => $cantidades[$i],
                        'precio' => $precios[$i],
                        'total' => $totales[$i],
                        'updated_at' => $ahora,
                    ]);
            }
        }

        if ($nuevas) {
            CompraDetalle::insert($nuevas);
        }

        $total = CompraDetalle::where('compra_id', $compra->id)->sum('total');

        Compra::where('id', $compra->id)->update([
            'total' => $total,
            'updated_at' => $ahora,
        ]);
    }
}
