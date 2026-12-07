@php
    $nombres = $this->participantes;
    $mesesCortos = ['ene','feb','mar','abr','may','jun','jul','ago','sep','oct','nov','dic'];
    $mesesLargos = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    $clp = fn ($n) => $n === null ? '—' : ($n < 0 ? '-' : '') . '$' . number_format(abs((float) $n), 0, ',', '.');
    $nombreMes = fn ($f) => ucfirst($mesesLargos[$f->month - 1]) . ' ' . $f->year;
    $a = $resumen->actual;
@endphp

<div class="mpe" x-data="{ verOtros: $persist(false).as('periodos-ver-otros') }">
    <style>
        .mpe { --acento:#4f46e5; --acento-suave:#eef2ff; --borde:#e5e7eb; --texto:#111827; --tenue:#6b7280;
               --ok:#059669; --mal:#dc2626; --ingreso:#10b981;
               color:var(--texto); font-size:14.5px; padding:32px 0 56px; }
        .mpe *, .mpe *::before, .mpe *::after { box-sizing:border-box; }
        .mpe h1, .mpe h2 { margin:0; color:var(--texto); text-transform:none; letter-spacing:normal; }
        .mpe a:hover { text-decoration:none; }

        .mpe-top { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:16px; margin-bottom:24px; }
        .mpe h1 { font-size:28px; font-weight:700; }
        .mpe-sub { color:var(--tenue); margin:6px 0 0; }
        .mpe-acciones { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
        .mpe-btn { display:inline-flex; align-items:center; gap:7px; height:40px; padding:0 15px; border-radius:10px; font-size:14px;
                   font-weight:600; border:1px solid #d1d5db; background:#fff; color:#374151; cursor:pointer; white-space:nowrap; transition:all .15s; }
        .mpe-btn:hover { border-color:var(--acento); color:var(--acento); }
        .mpe-btn--primario { background:var(--acento); border-color:var(--acento); color:#fff; box-shadow:0 4px 14px rgba(79,70,229,.3); }
        .mpe-btn--primario:hover { background:#4338ca; color:#fff; }
        .mpe-menu { position:relative; }
        .mpe-menu-lista { position:absolute; right:0; top:46px; z-index:20; background:#fff; border:1px solid var(--borde); border-radius:12px;
                          box-shadow:0 12px 30px rgba(16,24,40,.12); padding:6px; min-width:210px; }
        .mpe-menu-lista a { display:flex; align-items:center; gap:8px; padding:9px 12px; border-radius:8px; color:#374151; font-size:14px; }
        .mpe-menu-lista a:hover { background:var(--acento-suave); color:var(--acento); }

        .mpe-kpis { display:grid; grid-template-columns:repeat(4, minmax(0,1fr)); gap:16px; margin-bottom:22px; }
        @media (max-width: 991px) { .mpe-kpis { grid-template-columns:repeat(2, minmax(0,1fr)); } }
        .mpe-kpi { background:#fff; border:1px solid var(--borde); border-radius:14px; padding:16px 18px; }
        .mpe-kpi--oscuro { background:#0f172a; border-color:#0f172a; }
        .mpe-kpi span { display:block; font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:var(--tenue); }
        .mpe-kpi--oscuro span { color:#94a3b8; }
        .mpe-kpi strong { display:block; font-size:24px; font-weight:800; margin-top:6px; font-variant-numeric:tabular-nums; color:var(--texto); }
        .mpe-kpi--oscuro strong { color:#fff; }
        .mpe-kpi small { color:var(--tenue); font-size:12.5px; }
        .mpe-kpi--oscuro small { color:#94a3b8; }
        .mpe-kpi .mal { color:#fca5a5; } .mpe-kpi .bien { color:#6ee7b7; }
        .mpe-kpi:not(.mpe-kpi--oscuro) .mal { color:var(--mal); }

        .mpe-panel { background:#fff; border:1px solid var(--borde); border-radius:16px; box-shadow:0 1px 2px rgba(16,24,40,.04); margin-bottom:22px; }
        .mpe-panel-cab { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; padding:14px 18px; border-bottom:1px solid var(--borde); }
        .mpe-panel-cab h2 { font-size:16px; font-weight:700; }
        .mpe-segmento { display:inline-flex; background:#f1f5f9; border-radius:10px; padding:3px; }
        .mpe-segmento a { display:inline-block; padding:5px 12px; border-radius:8px; font-size:13px; font-weight:600; color:#475569; }
        .mpe-segmento a.activo { background:#fff; color:var(--texto); box-shadow:0 1px 2px rgba(0,0,0,.08); }
        .mpe-leyenda { display:flex; gap:16px; flex-wrap:wrap; font-size:12.5px; color:var(--tenue); }
        .mpe-leyenda i { display:inline-block; width:10px; height:10px; border-radius:3px; margin-right:6px; vertical-align:-1px; }

        /* Gráfico de barras */
        .mpe-grafico { overflow-x:auto; padding:18px 18px 8px; }
        .mpe-barras { display:flex; align-items:flex-end; gap:6px; height:220px; min-width:max-content; border-bottom:1px solid var(--borde); position:relative; }
        .mpe-mes { width:38px; height:100%; display:flex; align-items:flex-end; justify-content:center; gap:3px; position:relative;
                   border-radius:8px 8px 0 0; cursor:pointer; padding:0 3px; transition:background .15s; }
        .mpe-mes:hover, .mpe-mes.actual { background:var(--acento-suave); }
        .mpe-barra { width:13px; border-radius:4px 4px 0 0; min-height:2px; transition:height .3s; }
        .mpe-barra.gasto { background:var(--acento); }
        .mpe-barra.gasto.negativo { background:var(--mal); }
        .mpe-barra.ingreso { background:var(--ingreso); opacity:.55; }
        .mpe-mes.pasado .mpe-barra { opacity:.4; }
        .mpe-etiquetas { display:flex; gap:6px; min-width:max-content; padding-top:6px; }
        .mpe-etiquetas span { width:38px; text-align:center; font-size:11.5px; color:var(--tenue); line-height:1.25; }
        .mpe-etiquetas span.actual { color:var(--acento); font-weight:700; }
        .mpe-tip { position:absolute; bottom:calc(100% + 8px); left:50%; transform:translateX(-50%); background:#0f172a; color:#e2e8f0; z-index:30;
                   border-radius:10px; padding:10px 12px; font-size:12.5px; white-space:nowrap; pointer-events:none; box-shadow:0 10px 25px rgba(0,0,0,.2); }
        .mpe-tip b { color:#fff; display:block; margin-bottom:4px; font-size:13px; }
        .mpe-tip div { display:flex; justify-content:space-between; gap:16px; }

        /* Tabla */
        .mpe-tabla-wrap { overflow-x:auto; }
        .mpe-tabla { width:100%; border-collapse:separate; border-spacing:0; margin:0; }
        .mpe-tabla th { font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:.04em; color:var(--tenue); background:#f8fafc;
                        padding:11px 14px; border-bottom:1px solid var(--borde); text-align:left; white-space:nowrap; }
        .mpe-tabla td { padding:12px 14px; border-bottom:1px solid #f1f5f9; vertical-align:middle; white-space:nowrap; }
        .mpe-tabla .num { text-align:right; font-variant-numeric:tabular-nums; }
        .mpe-tabla tbody tr:hover { background:#fafaff; }
        .mpe-tabla tr.pasado td { color:#94a3b8; }
        .mpe-tabla tr.pasado td .mpe-periodo { color:#64748b; }
        .mpe-tabla tr.actual td { background:#f5f7ff; }
        .mpe-tabla tr.actual td:first-child { box-shadow:inset 3px 0 0 var(--acento); }
        .mpe-periodo { font-weight:600; color:var(--texto); }
        .mpe-chip { display:inline-block; margin-left:6px; padding:1px 8px; border-radius:999px; background:var(--acento); color:#fff; font-size:11px; font-weight:700; vertical-align:1px; }
        .mpe-meta { display:block; color:var(--tenue); font-size:12px; }
        .mpe-saldo { font-weight:700; }
        .mpe-saldo.mal { color:var(--mal); } .mpe-saldo.bien { color:var(--ok); }
        .mpe-saldo-barra { height:4px; border-radius:999px; background:#eef2f7; margin-top:5px; overflow:hidden; width:90px; margin-left:auto; }
        .mpe-saldo-barra div { height:100%; border-radius:999px; }
        .mpe-iconos { display:flex; gap:4px; justify-content:flex-end; }
        .mpe-icono { width:32px; height:32px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#64748b; }
        .mpe-icono:hover { background:var(--acento-suave); color:var(--acento); }
        .mpe-link { background:none; border:0; padding:0; color:var(--acento); font-weight:600; font-size:13px; cursor:pointer; }
        .mpe-vacio { text-align:center; padding:56px 20px; color:var(--tenue); }
        .mpe-cargando { opacity:.5; pointer-events:none; transition:opacity .15s; }
        [x-cloak] { display:none !important; }

        @media (max-width: 767px) {
            .mpe-tabla thead { display:none; }
            .mpe-tabla, .mpe-tabla tbody, .mpe-tabla tr, .mpe-tabla td { display:block; width:100%; }
            .mpe-tabla tr { padding:12px 16px; border-bottom:1px solid var(--borde); }
            .mpe-tabla td { border:0; padding:4px 0; display:flex; justify-content:space-between; gap:12px; text-align:right; white-space:normal; }
            .mpe-tabla td::before { content:attr(data-label); color:var(--tenue); font-size:12.5px; text-align:left; }
            .mpe-tabla td.mpe-celda-periodo::before { content:none; }
            .mpe-tabla tr.actual td:first-child { box-shadow:none; }
            .mpe-saldo-barra { display:none; }
        }
    </style>

    {{-- Encabezado --}}
    <div class="mpe-top">
        <div>
            <h1>Períodos</h1>
            <p class="mpe-sub">Gastos, ingresos y saldo mes a mes.</p>
        </div>
        <div class="mpe-acciones">
            <div class="mpe-menu" x-data="{ abierto: false }" @click.outside="abierto = false" @keydown.escape.window="abierto = false">
                <button type="button" class="mpe-btn" @click="abierto = !abierto" :aria-expanded="abierto">
                    <i class="fa fa-line-chart"></i> Proyección <i class="fa fa-angle-down"></i>
                </button>
                <div class="mpe-menu-lista" x-show="abierto" x-transition.origin.top.right x-cloak>
                    <a href="{{ url('movimientos/proyeccion/tipgas') }}"><i class="fa fa-tags"></i> Por tipo de gasto</a>
                    <a href="{{ url('movimientos/proyeccion/categ') }}"><i class="fa fa-folder-o"></i> Por categoría</a>
                    <a href="{{ url('movimientos/proyeccion/medpag') }}"><i class="fa fa-credit-card"></i> Por medio de pago</a>
                </div>
            </div>
            <a href="{{ url('movimientos') }}" class="mpe-btn"><i class="fa fa-list-ul"></i> Movimientos</a>
            <a href="{{ url('movimientos/exportar') }}" class="mpe-btn"><i class="fa fa-download"></i> Exportar</a>
            <a href="{{ url('movimientos/create') }}" class="mpe-btn mpe-btn--primario"><i class="fa fa-plus"></i> Nuevo gasto</a>
        </div>
    </div>

    {{-- Resumen --}}
    <div class="mpe-kpis">
        <div class="mpe-kpi mpe-kpi--oscuro">
            <span>Saldo de {{ $mesesLargos[now()->month - 1] }}</span>
            @if($a && $a->saldo !== null)
                <strong class="{{ $a->saldo < 0 ? 'mal' : 'bien' }}">{{ $clp($a->saldo) }}</strong>
                <small>{{ $clp($a->ingreso) }} ingresos − {{ $clp($a->user1) }} tu parte</small>
            @else
                <strong>—</strong>
                <small>{{ $a ? 'Sin ingresos registrados este mes' : 'Sin cuotas este mes' }}</small>
            @endif
        </div>
        <div class="mpe-kpi">
            <span>Tu parte este mes</span>
            <strong>{{ $clp($a->user1 ?? 0) }}</strong>
            <small>de {{ $clp($a->total ?? 0) }} en {{ $a->cuotas ?? 0 }} cuotas</small>
        </div>
        <div class="mpe-kpi">
            <span>Promedio próximos meses</span>
            <strong>{{ $clp($resumen->promedio6) }}</strong>
            <small>tu parte · promedio de {{ $resumen->meses_promedio }} {{ $resumen->meses_promedio == 1 ? 'mes' : 'meses' }}</small>
        </div>
        <div class="mpe-kpi">
            <span>Meses en negativo</span>
            <strong class="{{ $resumen->negativos ? 'mal' : '' }}">{{ $resumen->negativos }}</strong>
            <small>
                @if($resumen->mayor)
                    Mes más alto: {{ ucfirst($mesesCortos[$resumen->mayor->fecha->month - 1]) }} {{ $resumen->mayor->fecha->year }} ({{ $clp($resumen->mayor->user1) }})
                @else
                    desde este mes en adelante
                @endif
            </small>
        </div>
    </div>

    <div wire:loading.class="mpe-cargando" wire:target="rango">

    {{-- Gráfico --}}
    <div class="mpe-panel">
        <div class="mpe-panel-cab">
            <h2>Tu parte vs. ingresos</h2>
            <div class="mpe-leyenda">
                <span><i style="background:var(--acento)"></i>Tu parte</span>
                <span><i style="background:var(--ingreso);opacity:.55"></i>Ingresos</span>
                <span><i style="background:var(--mal)"></i>Mes con saldo negativo</span>
            </div>
            <div class="mpe-segmento" role="tablist">
                @foreach(\App\Livewire\Admin\Movimiento\Periodos::RANGOS as $clave => [, , $texto])
                    <a href="{{ $this->urlRango($clave) }}" role="tab" class="{{ $rango === $clave ? 'activo' : '' }}"
                       aria-selected="{{ $rango === $clave ? 'true' : 'false' }}"
                       wire:click.prevent="$set('rango', '{{ $clave }}')">{{ $texto }}</a>
                @endforeach
            </div>
        </div>

        @if($filas->isEmpty())
            <div class="mpe-vacio">
                <i class="fa fa-bar-chart" style="font-size:34px;color:#cbd5e1"></i>
                <p style="margin-top:10px">No hay cuotas en este rango.</p>
            </div>
        @else
            <div class="mpe-grafico" x-data x-init="$nextTick(() => { const a = $el.querySelector('.mpe-mes.actual'); if (a) $el.scrollLeft = a.offsetLeft - 120; })">
                <div class="mpe-barras">
                    @foreach($filas as $f)
                        @php
                            $hGasto = round((float) $f->user1 / $maximo * 100, 1);
                            $hIngreso = round((float) $f->ingreso / $maximo * 100, 1);
                            $negativo = $f->saldo !== null && $f->saldo < 0;
                        @endphp
                        <a href="{{ url('movimientodetalles/mes/' . $f->clave . '/0') }}" wire:key="barra-{{ $f->clave }}"
                           class="mpe-mes {{ $f->es_actual ? 'actual' : '' }} {{ $f->es_pasado ? 'pasado' : '' }}"
                           x-data="{ tip: false }" @mouseenter="tip = true" @mouseleave="tip = false" @focus="tip = true" @blur="tip = false"
                           aria-label="{{ $nombreMes($f->fecha) }}: tu parte {{ $clp($f->user1) }}, ingresos {{ $clp($f->ingreso) }}, saldo {{ $clp($f->saldo) }}">
                            <div class="mpe-barra gasto {{ $negativo ? 'negativo' : '' }}" style="height: {{ $hGasto }}%"></div>
                            <div class="mpe-barra ingreso" style="height: {{ $hIngreso }}%"></div>
                            <div class="mpe-tip" x-show="tip" x-transition.opacity x-cloak>
                                <b>{{ $nombreMes($f->fecha) }}</b>
                                <div><span>Tu parte</span><span>{{ $clp($f->user1) }}</span></div>
                                <div><span>Ingresos</span><span>{{ $clp($f->ingreso) }}</span></div>
                                <div><span>Saldo</span><span style="color: {{ $negativo ? '#fca5a5' : '#6ee7b7' }}">{{ $clp($f->saldo) }}</span></div>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="mpe-etiquetas" aria-hidden="true">
                    @foreach($filas as $i => $f)
                        <span class="{{ $f->es_actual ? 'actual' : '' }}">
                            {{ $mesesCortos[$f->fecha->month - 1] }}
                            @if($i === 0 || $f->fecha->month === 1)<br>{{ $f->fecha->format('y') }}@endif
                        </span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Tabla --}}
    @if($filas->isNotEmpty())
    <div class="mpe-panel">
        <div class="mpe-panel-cab">
            <h2>Detalle por mes</h2>
            @if($conMontos->isNotEmpty())
                <button type="button" class="mpe-link" @click="verOtros = !verOtros">
                    <i class="fa" :class="verOtros ? 'fa-eye-slash' : 'fa-users'"></i>
                    <span x-text="verOtros ? 'Ocultar participantes' : 'Ver participantes'">Ver participantes</span>
                </button>
            @endif
        </div>
        <div class="mpe-tabla-wrap">
            <table class="mpe-tabla">
                <thead>
                    <tr>
                        <th>Período</th>
                        <th class="num">Ingresos</th>
                        <th class="num">Tu parte</th>
                        <th class="num">Saldo</th>
                        <th class="num">Total cuotas</th>
                        @foreach($conMontos as $u)
                            <th class="num" x-show="verOtros" x-cloak>{{ $nombres[$u] }}</th>
                        @endforeach
                        <th class="num"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($filas as $f)
                        @php
                            $negativo = $f->saldo !== null && $f->saldo < 0;
                            $uso = ($f->ingreso ?? 0) > 0 ? min(100, round((float) $f->user1 / (float) $f->ingreso * 100)) : null;
                        @endphp
                        <tr wire:key="fila-{{ $f->clave }}" class="{{ $f->es_actual ? 'actual' : '' }} {{ $f->es_pasado ? 'pasado' : '' }}">
                            <td class="mpe-celda-periodo">
                                <span class="mpe-periodo">{{ $nombreMes($f->fecha) }}</span>
                                @if($f->es_actual)<span class="mpe-chip">Actual</span>@endif
                                <span class="mpe-meta">{{ $f->cuotas }} {{ $f->cuotas == 1 ? 'cuota' : 'cuotas' }}</span>
                            </td>
                            <td data-label="Ingresos" class="num">{{ $clp($f->ingreso) }}</td>
                            <td data-label="Tu parte" class="num"><strong>{{ $clp($f->user1) }}</strong></td>
                            <td data-label="Saldo" class="num">
                                <span class="mpe-saldo {{ $f->saldo === null ? '' : ($negativo ? 'mal' : 'bien') }}">{{ $clp($f->saldo) }}</span>
                                @if($uso !== null)
                                    <div class="mpe-saldo-barra" title="Tu parte usa el {{ $uso }}% de los ingresos">
                                        <div style="width: {{ $uso }}%; background: {{ $uso >= 100 ? 'var(--mal)' : ($uso >= 85 ? '#f59e0b' : 'var(--ok)') }}"></div>
                                    </div>
                                @endif
                            </td>
                            <td data-label="Total cuotas" class="num">{{ $clp($f->total) }}</td>
                            @foreach($conMontos as $u)
                                <td data-label="{{ $nombres[$u] }}" class="num" x-show="verOtros" x-cloak>{{ $clp($f->{"user$u"}) }}</td>
                            @endforeach
                            <td class="num">
                                <div class="mpe-iconos">
                                    <a href="{{ url('movimientodetalles/mes/' . $f->clave . '/0') }}" class="mpe-icono" title="Ver cuotas del mes"><i class="fa fa-list-ul"></i></a>
                                    <a href="{{ url('movimientodetalles/mesEstado/4/' . $f->clave) }}" class="mpe-icono" title="Confirmados por medio de pago"><i class="fa fa-check-square-o"></i></a>
                                    <a href="{{ url('movimientodetalles/mesResumen/' . $f->clave) }}" class="mpe-icono" title="Resumen del mes"><i class="fa fa-pie-chart"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    </div>
</div>
