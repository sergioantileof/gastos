<?php

namespace App\Livewire\Admin\MovimientoDetalle;

use App\Http\Helpers;
use App\Models\Estado;
use App\Models\Movimiento;
use App\Models\MovimientoDetalle;
use App\Support\Participantes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Edición de una cuota. Ruta: movimientodetalles/edit/{id}/{idDet}/{estado}
 * ({estado} es la pestaña del mes a la que se vuelve al guardar).
 */
class EditarCuota extends Component
{
    #[Locked]
    public int $movimientoId;

    #[Locked]
    public int $cuotaId;

    #[Locked]
    public int $estadoVolver = 0;

    /** Datos fijos del movimiento y la cuota, solo para mostrar. */
    #[Locked]
    public array $info = [];

    public $total = '';
    public $estado_id = '';
    public $observacion = '';
    public $user1_porcentaje = '';
    public $user2_porcentaje = '';
    public $user3_porcentaje = '';
    public $user4_porcentaje = '';
    public $user5_porcentaje = '';

    /** Aplicar monto y reparto también a las cuotas siguientes del mismo gasto. */
    public $aplicarSiguientes = false;

    public function mount(int $movimiento, int $cuota, int $estado = 0): void
    {
        $this->estadoVolver = $estado;
        $this->cargar($movimiento, $cuota);
    }

    public function restablecer(): void
    {
        $this->cargar($this->movimientoId, $this->cuotaId);
        $this->aplicarSiguientes = false;
        $this->resetValidation();
    }

    private function cargar(int $movimientoId, int $cuotaId): void
    {
        $userId = Auth::id();

        $mov = Movimiento::leftJoin('categoria_gastos', 'categoria_gastos.id', 'movimientos.categoria_gasto_id')
            ->leftJoin('medio_pagos', 'medio_pagos.id', 'movimientos.medio_pago_id')
            ->leftJoin('proveedores', 'proveedores.id', 'movimientos.proveedor_id')
            ->where('movimientos.user_id', $userId)
            ->where('movimientos.id', $movimientoId)
            ->select('movimientos.*', 'categoria_gastos.descripcion as categoria', 'medio_pagos.descripcion as medio_pago',
                     'proveedores.descripcion as proveedor')
            ->firstOrFail();

        // Antes se buscaba con "id >= idDet", lo que podía abrir otra cuota.
        $cuota = MovimientoDetalle::where('user_id', $userId)
            ->where('movimiento_id', $mov->id)
            ->where('id', $cuotaId)
            ->where('estado_id', '!=', 2)
            ->firstOrFail();

        $hermanas = MovimientoDetalle::where('movimiento_id', $mov->id)
            ->where('user_id', $userId)
            ->where('estado_id', '!=', 2)
            ->orderBy('periodo')->orderBy('id')
            ->get(['id', 'periodo']);

        $posicion = $hermanas->search(fn ($h) => $h->id === $cuota->id);

        $this->movimientoId = $mov->id;
        $this->cuotaId = $cuota->id;
        $this->info = [
            'descripcion' => $mov->descripcion,
            'categoria' => $mov->categoria,
            'medio_pago' => $mov->medio_pago,
            'proveedor' => $mov->proveedor,
            'plazo' => (int) $mov->plazo,
            'total_movimiento' => (float) $mov->total,
            'cuota_sugerida' => (int) $mov->plazo === 0 ? (float) $mov->total : (float) ceil($mov->total / $mov->plazo),
            'periodo' => Carbon::parse($cuota->periodo)->toDateString(),
            'numero' => $posicion === false ? null : $posicion + 1,
            'cantidad' => $hermanas->count(),
            'siguientes' => $posicion === false ? 0 : $hermanas->count() - $posicion - 1,
            'anterior' => $posicion > 0 ? $hermanas[$posicion - 1]->id : null,
            'proxima' => $posicion !== false && $posicion < $hermanas->count() - 1 ? $hermanas[$posicion + 1]->id : null,
            'total_original' => (float) $cuota->total,
        ];

        $this->total = self::numero($cuota->total);
        $this->estado_id = (string) $cuota->estado_id;
        $this->observacion = (string) $cuota->observacion;
        for ($u = 1; $u <= 5; $u++) {
            $this->{"user{$u}_porcentaje"} = self::numero($cuota->{"user{$u}_porcentaje"});
        }
    }

    public function guardar()
    {
        $datos = $this->validate([
            'total' => ['required', 'numeric', 'min:0'],
            'estado_id' => ['required', 'integer', 'exists:estados,id', 'not_in:2'],
            'observacion' => ['nullable', 'string', 'max:255'],
            'user1_porcentaje' => ['required', 'numeric', 'min:0', 'max:100', Participantes::reglaMaximo100(fn () => $this->porcentajes())],
            'user2_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'user3_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'user4_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'user5_porcentaje' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'aplicarSiguientes' => ['boolean'],
        ], [
            'required' => 'Este campo es obligatorio.',
            'numeric' => 'Debe ser un número.',
            'min.numeric' => 'No puede ser negativo.',
            'max.numeric' => 'No puede superar el 100%.',
            'max.string' => 'Máximo :max caracteres.',
            'exists' => 'La opción elegida no es válida.',
            'not_in' => 'Para eliminar una cuota usa la pantalla del gasto.',
        ]);

        $userId = Auth::id();
        $reparto = self::reparto($datos['total'], $datos);
        $ahora = now();
        $siguientes = 0;

        DB::transaction(function () use ($datos, $reparto, $userId, $ahora, &$siguientes) {
            $afectados = MovimientoDetalle::where('id', $this->cuotaId)
                ->where('movimiento_id', $this->movimientoId)
                ->where('user_id', $userId)
                ->update($reparto + [
                    'total' => $datos['total'],
                    'estado_id' => $datos['estado_id'],
                    'observacion' => $datos['observacion'] ?: null,
                    'updated_at' => $ahora,
                ]);

            abort_if($afectados === 0, 404);

            if ($datos['aplicarSiguientes']) {
                // Solo monto y reparto; el estado y la nota de cada cuota se mantienen.
                $siguientes = MovimientoDetalle::where('movimiento_id', $this->movimientoId)
                    ->where('user_id', $userId)
                    ->where('estado_id', '!=', 2)
                    ->where('periodo', '>', $this->info['periodo'])
                    ->update($reparto + ['total' => $datos['total'], 'updated_at' => $ahora]);
            }
        });

        Session::flash('mensaje', 'Se ha modificado la cuota de ' . ucwords($this->info['descripcion'])
            . ($siguientes ? " y {$siguientes} " . ($siguientes === 1 ? 'cuota siguiente' : 'cuotas siguientes') : ''));

        return $this->redirect(url('movimientodetalles/mes/' . $this->info['periodo'] . '/' . $this->estadoVolver));
    }

    /** Montos por participante con la misma regla que el resto de la app (Helpers::distruyeGasto). */
    private static function reparto($total, array $datos): array
    {
        $columnas = [];
        for ($u = 1; $u <= 5; $u++) {
            $p = $datos["user{$u}_porcentaje"] ?? null;
            $p = ($p === '' ? null : $p);
            $columnas["user{$u}_porcentaje"] = $p;
            $columnas["user{$u}_monto"] = Helpers::distruyeGasto($total, $p, true);
        }
        return $columnas;
    }

    private function porcentajes(): array
    {
        return array_map(fn ($u) => $this->{"user{$u}_porcentaje"}, [1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5]);
    }

    #[Computed]
    public function participantes(): array
    {
        return Participantes::nombres(Auth::user());
    }

    #[Computed]
    public function estados()
    {
        return Estado::where('id', '!=', 2)->orderBy('id')->get(['id', 'descripcion']);
    }

    private static function numero($valor): string
    {
        if ($valor === null || $valor === '') return '';
        return rtrim(rtrim(number_format((float) $valor, 2, '.', ''), '0'), '.');
    }

    public function render()
    {
        return view('livewire.admin.movimiento-detalle.editar-cuota');
    }
}
