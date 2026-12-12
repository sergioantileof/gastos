<?php

namespace App\Livewire\Admin\Movimiento;

use App\Support\CategoriasPorTipo;
use App\Models\Estado;
use App\Models\MedioPago;
use App\Models\Movimiento;
use App\Models\MovimientoDetalle;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Listado de movimientos (ruta /movimientos) con búsqueda, filtros,
 * orden por columna, paginación y resumen del mes.
 */
class Listado extends Component
{
    use WithPagination;

    /** Columnas ordenables: clave en la URL => columna SQL. */
    private const ORDENES = [
        'fecha' => 'movimientos.created_at',
        'descripcion' => 'movimientos.descripcion',
        'total' => 'movimientos.total',
        'plazo' => 'movimientos.plazo',
        'inicio' => 'movimientos.periodo_inicio',
    ];

    private const VIGENCIAS = ['vigentes', 'terminados', 'todos'];
    private const POR_PAGINA = [15, 25, 50, 100];

    #[Url(as: 'buscar', except: '')]
    public $buscar = '';

    #[Url(as: 'tipo', except: '')]
    public $tipo = '';

    #[Url(as: 'categoria', except: '')]
    public $categoria = '';

    #[Url(as: 'medio', except: '')]
    public $medio = '';

    #[Url(as: 'estado', except: '')]
    public $estado = '';

    #[Url(as: 'vigencia', except: 'vigentes')]
    public $vigencia = 'vigentes';

    #[Url(as: 'orden', except: 'fecha')]
    public $orden = 'fecha';

    #[Url(as: 'dir', except: 'desc')]
    public $dir = 'desc';

    #[Url(as: 'por_pagina', except: 15)]
    // Sin tipo: los valores de la URL se normalizan en normalizar().
    public $porPagina = 15;

    /** Cualquier cambio de filtro vuelve a la página 1. */
    public function updated($propiedad): void
    {
        if ($propiedad !== 'paginators') {
            $this->resetPage();
        }
    }

    public function ordenarPor(string $columna): void
    {
        if (! isset(self::ORDENES[$columna])) {
            return;
        }

        $this->dir = ($this->orden === $columna && $this->dir === 'asc') ? 'desc' : 'asc';
        $this->orden = $columna;
        $this->resetPage();
    }

    /** Al cambiar el tipo, la categoría filtrada se descarta si no es de ese tipo. */
    public function updatedTipo(): void
    {
        if ($this->categoria !== ''
            && ! CategoriasPorTipo::compatible($this->filtros['categorias'], $this->categoria, $this->tipo)) {
            $this->categoria = '';
        }
    }

    public function limpiarFiltros(): void
    {
        $this->reset('buscar', 'tipo', 'categoria', 'medio', 'estado', 'vigencia');
        $this->resetPage();
    }

    /** Los valores que llegan por URL se normalizan (nunca se usan sin validar). */
    private function normalizar(): void
    {
        foreach (['buscar', 'vigencia', 'orden', 'dir'] as $p) {
            if (! is_string($this->$p)) $this->reset($p);
        }
        $this->porPagina = is_numeric($this->porPagina) ? (int) $this->porPagina : 15;
        if (! isset(self::ORDENES[$this->orden])) $this->orden = 'fecha';
        if (! in_array($this->dir, ['asc', 'desc'], true)) $this->dir = 'desc';
        if (! in_array($this->vigencia, self::VIGENCIAS, true)) $this->vigencia = 'vigentes';
        if (! in_array($this->porPagina, self::POR_PAGINA, true)) $this->porPagina = 15;
        foreach (['tipo', 'categoria', 'medio', 'estado'] as $f) {
            if (! is_scalar($this->$f) || ($this->$f !== '' && ! ctype_digit((string) $this->$f))) $this->$f = '';
        }
        $this->buscar = mb_substr(trim($this->buscar), 0, 70);
    }

    private function consultaBase()
    {
        $mesActual = now()->startOfMonth()->toDateString();

        return Movimiento::query()
            ->leftJoin('estados', 'estados.id', 'movimientos.estado_id')
            ->leftJoin('tipo_gastos', 'tipo_gastos.id', 'movimientos.tipo_gasto_id')
            ->leftJoin('categoria_gastos', 'categoria_gastos.id', 'movimientos.categoria_gasto_id')
            ->leftJoin('proveedores', 'proveedores.id', 'movimientos.proveedor_id')
            ->leftJoin('medio_pagos', 'medio_pagos.id', 'movimientos.medio_pago_id')
            ->where('movimientos.user_id', Auth::id())
            ->where('movimientos.estado_id', '!=', 2)
            ->when($this->vigencia === 'vigentes', fn ($q) => $q->where(fn ($q) => $q
                ->whereNull('movimientos.periodo_termino')
                ->orWhere('movimientos.periodo_termino', '>=', $mesActual)))
            ->when($this->vigencia === 'terminados', fn ($q) => $q->where('movimientos.periodo_termino', '<', $mesActual))
            ->when($this->tipo !== '', fn ($q) => $q->where('movimientos.tipo_gasto_id', (int) $this->tipo))
            ->when($this->categoria !== '', fn ($q) => $q->where('movimientos.categoria_gasto_id', (int) $this->categoria))
            ->when($this->medio !== '', fn ($q) => $q->where('movimientos.medio_pago_id', (int) $this->medio))
            ->when($this->estado !== '', fn ($q) => $q->where('movimientos.estado_id', (int) $this->estado))
            ->when($this->buscar !== '', function ($q) {
                $texto = '%' . addcslashes($this->buscar, '%_\\') . '%';
                $q->where(fn ($q) => $q
                    ->where('movimientos.descripcion', 'ilike', $texto)
                    ->orWhere('proveedores.descripcion', 'ilike', $texto)
                    ->orWhere('categoria_gastos.descripcion', 'ilike', $texto)
                    ->orWhere('tipo_gastos.descripcion', 'ilike', $texto));
            });
    }

    /** Cuotas del mes actual y del siguiente (una sola consulta). */
    #[Computed]
    public function resumenMes(): object
    {
        $actual = now()->startOfMonth();
        $siguiente = $actual->copy()->addMonthNoOverflow();

        $fila = MovimientoDetalle::where('user_id', Auth::id())
            ->whereIn('periodo', [$actual->toDateString(), $siguiente->toDateString()])
            ->where('estado_id', '!=', 2)
            ->selectRaw('COALESCE(SUM(total) FILTER (WHERE periodo = ?), 0) AS total_actual', [$actual->toDateString()])
            ->selectRaw('COALESCE(SUM(user1_monto) FILTER (WHERE periodo = ?), 0) AS mio_actual', [$actual->toDateString()])
            ->selectRaw('COUNT(*) FILTER (WHERE periodo = ?) AS cuotas_actual', [$actual->toDateString()])
            ->selectRaw('COALESCE(SUM(total) FILTER (WHERE periodo = ?), 0) AS total_siguiente', [$siguiente->toDateString()])
            ->first();

        $fila->mes_actual = $actual;
        $fila->mes_siguiente = $siguiente;

        return $fila;
    }

    #[Computed]
    public function filtros(): array
    {
        $uid = Auth::id();
        $tiposYCategorias = CategoriasPorTipo::catalogo($uid);

        return [
            'tipos' => $tiposYCategorias['tipos'],
            'categorias' => $tiposYCategorias['categorias'],
            // Categorías que se ofrecen según el tipo filtrado.
            'gruposCategoria' => CategoriasPorTipo::grupos($tiposYCategorias['tipos'], $tiposYCategorias['categorias'], $this->tipo),
            'medios' => MedioPago::where('user_id', $uid)->orderBy('descripcion')->get(['id', 'descripcion']),
            'estados' => Estado::where('id', '!=', 2)->orderBy('id')->get(['id', 'descripcion']),
        ];
    }

    /**
     * URL del listado con el estado actual más los cambios indicados. Se usa en
     * los href de orden, pestañas y paginación: con Livewire activo el clic se
     * intercepta (wire:click.prevent); sin JavaScript, el enlace funciona igual.
     */
    public function urlCon(array $cambios = []): string
    {
        $defectos = ['buscar' => '', 'tipo' => '', 'categoria' => '', 'medio' => '', 'estado' => '', 'vigencia' => 'vigentes',
                     'orden' => 'fecha', 'dir' => 'desc', 'por_pagina' => 15, 'page' => 1];

        $valores = array_merge([
            'buscar' => $this->buscar, 'tipo' => $this->tipo, 'categoria' => $this->categoria, 'medio' => $this->medio,
            'estado' => $this->estado, 'vigencia' => $this->vigencia, 'orden' => $this->orden,
            'dir' => $this->dir, 'por_pagina' => $this->porPagina, 'page' => $this->getPage(),
        ], $cambios);

        $query = array_filter($valores, fn ($v, $k) => (string) $v !== (string) $defectos[$k], ARRAY_FILTER_USE_BOTH);

        return url('movimientos') . ($query ? '?' . http_build_query($query) : '');
    }

    /** Dirección que tendría la columna al hacer clic en su encabezado. */
    public function dirSiguiente(string $columna): string
    {
        return ($this->orden === $columna && $this->dir === 'asc') ? 'desc' : 'asc';
    }

    public function hayFiltros(): bool
    {
        return $this->buscar !== '' || $this->tipo !== '' || $this->categoria !== '' || $this->medio !== ''
            || $this->estado !== '' || $this->vigencia !== 'vigentes';
    }

    /** Avance de las cuotas en el tiempo: [cuota actual, total de cuotas] o null si no aplica. */
    public static function avance($inicio, $termino): ?array
    {
        if (! $inicio || ! $termino) {
            return null;
        }

        $ini = Carbon::parse($inicio)->startOfMonth();
        $fin = Carbon::parse($termino)->startOfMonth();
        // Carbon 3 devuelve diferencias con signo y como float: se redondea.
        $total = max(1, (int) round($ini->diffInMonths($fin)) + 1);
        $hoy = now()->startOfMonth();
        $actual = $hoy->lt($ini) ? 0 : min((int) round($ini->diffInMonths($hoy)) + 1, $total);

        return [$actual, $total];
    }

    public function render()
    {
        $this->normalizar();

        $base = $this->consultaBase();

        $totales = (clone $base)
            ->selectRaw('COUNT(*) AS cantidad, COALESCE(SUM(movimientos.total), 0) AS total')
            ->first();

        $movimientos = (clone $base)
            ->select(
                'movimientos.*',
                'estados.descripcion as estado_descripcion',
                'tipo_gastos.descripcion as tipo_gasto_descripcion',
                'categoria_gastos.descripcion as categoria_gasto_descripcion',
                'proveedores.descripcion as proveedor_descripcion',
                'medio_pagos.descripcion as medio_pago_descripcion'
            )
            ->orderBy(self::ORDENES[$this->orden], $this->dir)
            ->orderBy('movimientos.id', 'desc')
            ->paginate($this->porPagina);

        return view('livewire.admin.movimiento.listado', [
            'movimientos' => $movimientos,
            'totales' => $totales,
            'opcionesPorPagina' => self::POR_PAGINA,
        ]);
    }
}
