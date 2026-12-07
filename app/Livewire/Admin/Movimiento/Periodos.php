<?php

namespace App\Livewire\Admin\Movimiento;

use App\Support\Participantes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Resumen por período (mes): gastos, reparto, ingresos y saldo.
 * Ruta: /movimientos/periodos
 */
class Periodos extends Component
{
    /** Rangos disponibles: clave => [meses hacia atrás, meses hacia adelante, etiqueta]. */
    public const RANGOS = [
        'corto' => [2, 3, '6 meses'],
        'anio' => [3, 8, '12 meses'],
        'todo' => [8, 30, 'Todo'],
    ];

    #[Url(as: 'rango', except: 'todo')]
    public $rango = 'todo';

    public function urlRango(string $rango): string
    {
        return url('movimientos/periodos') . ($rango === 'todo' ? '' : '?rango=' . $rango);
    }

    #[Computed]
    public function participantes(): array
    {
        return Participantes::nombres(Auth::user());
    }

    /**
     * Misma lógica que la consulta original: ingresos (estados 1 y 4) agregados
     * una vez por período y unidos a la suma de cuotas del mes.
     */
    private function periodos(Carbon $desde, Carbon $hasta): array
    {
        $userId = Auth::id();

        return DB::select("
            WITH ing AS (
                SELECT periodo_inicio AS periodo, SUM(total) AS total
                FROM ingresos
                WHERE user_id = ?
                AND estado_id IN (1, 4)
                GROUP BY periodo_inicio
            )
            SELECT
                 md.periodo
                ,SUM(md.total) AS total
                ,SUM(md.user1_monto) AS user1
                ,SUM(md.user2_monto) AS user2
                ,SUM(md.user3_monto) AS user3
                ,SUM(md.user4_monto) AS user4
                ,SUM(md.user5_monto) AS user5
                ,COUNT(*) AS cuotas
                ,ing.total AS ingreso
                ,ROUND(ing.total::numeric - SUM(md.user1_monto)::numeric, 0) AS saldo
            FROM movimiento_detalles md
            LEFT JOIN ing ON ing.periodo = md.periodo
            WHERE md.periodo >= ?
            AND md.periodo <= ?
            AND md.user_id = ?
            GROUP BY md.periodo, ing.total
            ORDER BY md.periodo
        ", [$userId, $desde->toDateString(), $hasta->toDateString(), $userId]);
    }

    public function render()
    {
        if (! is_string($this->rango) || ! isset(self::RANGOS[$this->rango])) {
            $this->rango = 'todo';
        }

        [$atras, $adelante] = self::RANGOS[$this->rango];
        $mesActual = now()->startOfMonth();

        $filas = collect($this->periodos(
            $mesActual->copy()->subMonthsNoOverflow($atras),
            $mesActual->copy()->addMonthsNoOverflow($adelante)
        ))->map(function ($f) use ($mesActual) {
            $fecha = Carbon::parse($f->periodo)->startOfMonth();
            $f->fecha = $fecha;
            $f->clave = $fecha->format('Y-m-d');
            $f->es_actual = $fecha->equalTo($mesActual);
            $f->es_pasado = $fecha->lt($mesActual);
            $f->otros = (float) $f->user2 + (float) $f->user3 + (float) $f->user4 + (float) $f->user5;
            return $f;
        });

        $actual = $filas->firstWhere('es_actual', true);
        $futuros = $filas->filter(fn ($f) => ! $f->es_pasado);
        $proximos6 = $futuros->take(6);

        $resumen = (object) [
            'actual' => $actual,
            'promedio6' => $proximos6->count() ? $proximos6->avg(fn ($f) => (float) $f->user1) : 0,
            'meses_promedio' => $proximos6->count(),
            'negativos' => $futuros->filter(fn ($f) => $f->saldo !== null && (float) $f->saldo < 0)->count(),
            'mayor' => $futuros->sortByDesc(fn ($f) => (float) $f->user1)->first(),
        ];

        // Escala del gráfico: el mayor valor entre "tu parte" e ingresos.
        $maximo = max(1, (float) $filas->max(fn ($f) => max((float) $f->user1, (float) $f->ingreso)));

        // Columnas de participantes que tienen algún monto en el rango.
        $conMontos = collect([2, 3, 4, 5])->filter(fn ($u) => $filas->sum(fn ($f) => (float) $f->{"user$u"}) > 0)->values();

        return view('livewire.admin.movimiento.periodos', [
            'filas' => $filas,
            'resumen' => $resumen,
            'maximo' => $maximo,
            'conMontos' => $conMontos,
        ]);
    }
}
