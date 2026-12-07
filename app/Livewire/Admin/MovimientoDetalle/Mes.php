<?php

namespace App\Livewire\Admin\MovimientoDetalle;

use App\Models\Estado;
use App\Models\MovimientoDetalle;
use App\Support\Participantes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Cuotas de un mes. Rutas:
 *   movimientodetalles/mes/{periodo}/{estado}
 *   movimientodetalles/detalle/{id}/{tipo}/{periodo}   (filtrado por tipo, categoría o medio de pago)
 */
class Mes extends Component
{
    /** Filtros de la ruta "detalle": clave => [columna en movimientos, tabla catálogo, etiqueta]. */
    public const FILTROS = [
        'tipgas' => ['tipo_gasto_id', 'tipo_gastos', 'Tipo de gasto'],
        'categ'  => ['categoria_gasto_id', 'categoria_gastos', 'Categoría'],
        'medpag' => ['medio_pago_id', 'medio_pagos', 'Medio de pago'],
    ];

    private const ORDENES = ['descripcion', 'monto', 'categoria'];
    private const AGRUPACIONES = ['', 'categoria', 'medio'];

    /** Estados que se pueden alternar con un clic: activo <-> confirmado. */
    public const ESTADO_ACTIVO = 1;
    public const ESTADO_CONFIRMADO = 4;

    #[Locked]
    public string $periodo;

    #[Locked]
    public ?string $filtroTipo = null;

    #[Locked]
    public ?int $filtroId = null;

    /** 0 = todos (menos eliminados). Se refleja en la URL con history.replaceState. */
    public $estado = 0;

    #[Url(as: 'buscar', except: '')]
    public $buscar = '';

    #[Url(as: 'agrupar', except: '')]
    public $agrupar = '';

    #[Url(as: 'orden', except: 'descripcion')]
    public $orden = 'descripcion';

    public function mount(string $periodo, $estado = 0, ?string $filtroTipo = null, $filtroId = null): void
    {
        try {
            $this->periodo = Carbon::parse($periodo)->startOfMonth()->toDateString();
        } catch (\Throwable) {
            abort(404);
        }

        $this->estado = (int) $estado;

        if ($filtroTipo !== null) {
            abort_unless(isset(self::FILTROS[$filtroTipo]), 404);
            $this->filtroTipo = $filtroTipo;
            $this->filtroId = (int) $filtroId;
        }
    }

    public function updatedEstado(): void
    {
        $this->estado = (int) $this->estado;
        // Mantiene la dirección del navegador sincronizada con la pestaña elegida.
        if ($this->filtroTipo === null) {
            $this->js('history.replaceState(history.state, "", ' . json_encode($this->urlMes($this->periodo, $this->estado)) . ')');
        }
    }

    /** Alterna una cuota entre activa y confirmada. */
    public function alternarConfirmado(int $id): void
    {
        $detalle = MovimientoDetalle::where('id', $id)
            ->where('user_id', Auth::id())
            ->whereIn('estado_id', [self::ESTADO_ACTIVO, self::ESTADO_CONFIRMADO])
            ->first();

        if (! $detalle) {
            return;
        }

        MovimientoDetalle::where('id', $detalle->id)->update([
            'estado_id' => $detalle->estado_id == self::ESTADO_CONFIRMADO ? self::ESTADO_ACTIVO : self::ESTADO_CONFIRMADO,
            'updated_at' => now(),
        ]);
    }

    public function urlMes(string $periodo, int $estado): string
    {
        $query = array_filter(['buscar' => $this->buscar, 'agrupar' => $this->agrupar,
                               'orden' => $this->orden === 'descripcion' ? '' : $this->orden]);

        $base = $this->filtroTipo
            ? url("movimientodetalles/detalle/{$this->filtroId}/{$this->filtroTipo}/{$periodo}")
            : url("movimientodetalles/mes/{$periodo}/{$estado}");

        return $base . ($query ? '?' . http_build_query($query) : '');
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

    /** Nombre del elemento filtrado en la ruta "detalle" (ej. la categoría). */
    #[Computed]
    public function nombreFiltro(): ?string
    {
        if (! $this->filtroTipo) {
            return null;
        }

        [, $tabla] = self::FILTROS[$this->filtroTipo];

        return DB::table($tabla)->where('user_id', Auth::id())->where('id', $this->filtroId)->value('descripcion');
    }

    /** Cuotas del mes del usuario (sin eliminadas), con el filtro de la ruta si lo hay. */
    private function base()
    {
        return MovimientoDetalle::query()
            ->join('movimientos', 'movimientos.id', '=', 'movimiento_detalles.movimiento_id')
            ->where('movimiento_detalles.user_id', Auth::id())
            ->where('movimiento_detalles.periodo', $this->periodo)
            ->where('movimiento_detalles.estado_id', '!=', 2)
            ->where('movimientos.estado_id', '!=', 2)
            ->when($this->filtroTipo, fn ($q) => $q->where('movimientos.' . self::FILTROS[$this->filtroTipo][0], $this->filtroId));
    }

    private function normalizar(): void
    {
        foreach (['buscar', 'agrupar', 'orden'] as $p) {
            if (! is_string($this->$p)) $this->reset($p);
        }
        if (! in_array($this->orden, self::ORDENES, true)) $this->orden = 'descripcion';
        if (! in_array($this->agrupar, self::AGRUPACIONES, true)) $this->agrupar = '';
        $this->buscar = mb_substr(trim($this->buscar), 0, 70);
        $this->estado = is_numeric($this->estado) ? (int) $this->estado : 0;
    }

    public function render()
    {
        $this->normalizar();

        // Totales por estado (para las pestañas y el resumen): una consulta.
        $porEstado = (clone $this->base())
            ->groupBy('movimiento_detalles.estado_id')
            ->selectRaw('movimiento_detalles.estado_id, COUNT(*) AS cuotas,
                         COALESCE(SUM(movimiento_detalles.total), 0) AS total,
                         COALESCE(SUM(movimiento_detalles.user1_monto), 0) AS mio')
            ->get()
            ->keyBy('estado_id');

        $resumen = (object) [
            'cuotas' => (int) $porEstado->sum('cuotas'),
            'total' => (float) $porEstado->sum('total'),
            'mio' => (float) $porEstado->sum('mio'),
            'confirmado' => (float) ($porEstado[self::ESTADO_CONFIRMADO]->total ?? 0),
            'confirmadas' => (int) ($porEstado[self::ESTADO_CONFIRMADO]->cuotas ?? 0),
            'activo' => (float) ($porEstado[self::ESTADO_ACTIVO]->total ?? 0),
            'activas' => (int) ($porEstado[self::ESTADO_ACTIVO]->cuotas ?? 0),
        ];

        $orden = match ($this->orden) {
            'monto' => ['movimiento_detalles.total', 'desc'],
            'categoria' => ['categoria_gastos.descripcion', 'asc'],
            default => ['movimientos.descripcion', 'asc'],
        };

        $cuotas = $this->base()
            ->leftJoin('estados', 'estados.id', '=', 'movimiento_detalles.estado_id')
            ->leftJoin('categoria_gastos', 'categoria_gastos.id', '=', 'movimientos.categoria_gasto_id')
            ->leftJoin('tipo_gastos', 'tipo_gastos.id', '=', 'movimientos.tipo_gasto_id')
            ->leftJoin('medio_pagos', 'medio_pagos.id', '=', 'movimientos.medio_pago_id')
            ->leftJoin('proveedores', 'proveedores.id', '=', 'movimientos.proveedor_id')
            ->when($this->estado !== 0, fn ($q) => $q->where('movimiento_detalles.estado_id', $this->estado))
            ->when($this->buscar !== '', function ($q) {
                $texto = '%' . addcslashes($this->buscar, '%_\\') . '%';
                $q->where(fn ($q) => $q
                    ->where('movimientos.descripcion', 'ilike', $texto)
                    ->orWhere('movimiento_detalles.observacion', 'ilike', $texto)
                    ->orWhere('categoria_gastos.descripcion', 'ilike', $texto)
                    ->orWhere('medio_pagos.descripcion', 'ilike', $texto)
                    ->orWhere('proveedores.descripcion', 'ilike', $texto));
            })
            ->select(
                'movimiento_detalles.*',
                'movimientos.descripcion as movimiento_descripcion',
                'movimientos.plazo',
                'estados.descripcion as estado_descripcion',
                'categoria_gastos.descripcion as categoria_descripcion',
                'tipo_gastos.descripcion as tipo_gasto_descripcion',
                'medio_pagos.descripcion as medio_pago_descripcion',
                'proveedores.descripcion as proveedor_descripcion',
            )
            // Número de cuota dentro del movimiento ("3 de 12").
            ->selectRaw('(SELECT COUNT(*) FROM movimiento_detalles d2
                          WHERE d2.movimiento_id = movimiento_detalles.movimiento_id
                          AND d2.periodo <= movimiento_detalles.periodo AND d2.estado_id != 2) AS cuota_numero')
            ->selectRaw('(SELECT COUNT(*) FROM movimiento_detalles d3
                          WHERE d3.movimiento_id = movimiento_detalles.movimiento_id AND d3.estado_id != 2) AS cuota_total')
            ->orderBy($orden[0], $orden[1])
            ->orderBy('movimiento_detalles.id')
            ->get();

        $grupos = match ($this->agrupar) {
            'categoria' => $cuotas->groupBy(fn ($c) => $c->categoria_descripcion ?? 'Sin categoría'),
            'medio' => $cuotas->groupBy(fn ($c) => $c->medio_pago_descripcion ?? 'Sin medio de pago'),
            default => collect(['' => $cuotas]),
        };

        if ($this->agrupar !== '') {
            $grupos = $grupos->sortByDesc(fn ($g) => $g->sum('total'));
        }

        // Columnas de participantes con algún monto en el mes.
        $conMontos = collect([2, 3, 4, 5])
            ->filter(fn ($u) => $cuotas->sum(fn ($c) => (float) $c->{"user{$u}_monto"}) > 0)
            ->values();

        $mes = Carbon::parse($this->periodo);

        return view('livewire.admin.movimiento-detalle.mes', [
            'cuotas' => $cuotas,
            'grupos' => $grupos,
            'resumen' => $resumen,
            'porEstado' => $porEstado,
            'conMontos' => $conMontos,
            'mes' => $mes,
            'mesAnterior' => $mes->copy()->subMonthNoOverflow()->toDateString(),
            'mesSiguiente' => $mes->copy()->addMonthNoOverflow()->toDateString(),
        ]);
    }
}
