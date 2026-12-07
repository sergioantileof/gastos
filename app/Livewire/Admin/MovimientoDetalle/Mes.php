<?php

namespace App\Livewire\Admin\MovimientoDetalle;

use App\Models\MovimientoDetalle;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;    

class Mes extends Component
{

    use WithPagination;

    public int $porPagina = 15;
    // #[Locked]: el navegador no puede modificar estos valores entre peticiones.
    #[Locked]
    public string $periodo;

    #[Locked]
    public int $estado;

    public function mount(string $periodo, int $estado)
    {
        $this->periodo = $periodo;
        $this->estado = ($estado == 0) ? 0 : $estado;
    }

    public function render()
    {
        // Antes el modelo User completo era una propiedad pública (se serializaba
        // al navegador en cada petición). Basta con el id del usuario autenticado.
        $userId = Auth::id();
        $operador = ($this->estado == 0) ? "!=" : "=";

        $datoDetalles = MovimientoDetalle::leftJoin("estados", "estados.id", "movimiento_detalles.estado_id")
                        ->leftJoin("movimientos", "movimientos.id", "movimiento_detalles.movimiento_id")
                        ->leftJoin("categoria_gastos", "categoria_gastos.id", "movimientos.categoria_gasto_id")
                        ->leftJoin("tipo_gastos", "tipo_gastos.id", "movimientos.tipo_gasto_id")
                        ->leftJoin("medio_pagos", "medio_pagos.id", "movimientos.medio_pago_id")
                        ->select(
                                    "movimiento_detalles.*"
                                    ,"estados.descripcion as estado_descripcion"
                                    ,DB::Raw("CONCAT(movimientos.descripcion, COALESCE(CONCAT(' | ', movimiento_detalles.observacion), '')) as movimiento_descripcion")                                        
                                    ,"categoria_gastos.descripcion as categoria_gasto_descripcion"
                                    ,"tipo_gastos.descripcion as tipo_gasto_descripcion"
                                    ,"medio_pagos.descripcion as medio_pago_descripcion"
                                )
                        ->where("movimiento_detalles.user_id", "=", $userId)
                        ->where("movimiento_detalles.periodo", "=", $this->periodo)
                        ->where("movimiento_detalles.estado_id", $operador, $this->estado)
                        ->where("movimientos.estado_id", "!=", 2)
                        //->paginate($this->porPagina);
                        ->get();

        return view('livewire.admin.movimiento-detalle.mes', compact('datoDetalles'));

    }
}
