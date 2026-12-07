@php
    $nombres = $this->participantes;
    $meses = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    $clp = fn ($n) => ($n < 0 ? '-' : '') . '$' . number_format(abs((float) $n), 0, ',', '.');
    $tituloMes = ucfirst($meses[$mes->month - 1]) . ' ' . $mes->year;
    $coloresEstado = [1 => 'verde', 3 => 'ambar', 4 => 'azul'];
    $pctConfirmado = $resumen->total > 0 ? round($resumen->confirmado / $resumen->total * 100) : 0;
    $estadoConfirmado = $this->estados->firstWhere('id', \App\Livewire\Admin\MovimientoDetalle\Mes::ESTADO_CONFIRMADO);
    $estadoActivo = $this->estados->firstWhere('id', \App\Livewire\Admin\MovimientoDetalle\Mes::ESTADO_ACTIVO);
    $csv = $cuotas->map(fn ($c) => [
        $c->movimiento_descripcion, $c->observacion, $c->categoria_descripcion, $c->medio_pago_descripcion,
        $c->cuota_numero . '/' . $c->cuota_total, (float) $c->total, (float) $c->user1_monto, $c->estado_descripcion,
    ])->values();
@endphp

<div class="mde" x-data="{
        verOtros: $persist(false).as('mes-ver-otros'),
        csv: @js($csv),
        descargarCsv() {
            const esc = v => '&quot;' + String(v ?? '').replace(/&quot;/g, '&quot;&quot;') + '&quot;';
            const filas = [['Gasto','Observación','Categoría','Medio de pago','Cuota','Monto','Tu parte','Estado'], ...this.csv];
            const texto = '﻿' + filas.map(f => f.map(esc).join(';')).join('\r\n');
            const a = document.createElement('a');
            a.href = URL.createObjectURL(new Blob([texto], { type: 'text/csv;charset=utf-8' }));
            a.download = 'cuotas-{{ $mes->format('Y-m') }}.csv';
            a.click();
            URL.revokeObjectURL(a.href);
        }
     }"
     @keydown.window.slash="if (!['INPUT','SELECT','TEXTAREA'].includes($event.target.tagName)) { $event.preventDefault(); $refs.buscar.focus(); }">
    <style>
        .mde { --acento:#4f46e5; --acento-suave:#eef2ff; --borde:#e5e7eb; --texto:#111827; --tenue:#6b7280; --ok:#059669;
               color:var(--texto); font-size:14.5px; padding:32px 0 56px; }
        .mde *, .mde *::before, .mde *::after { box-sizing:border-box; }
        .mde h1, .mde h2 { margin:0; color:var(--texto); text-transform:none; letter-spacing:normal; }
        .mde a:hover { text-decoration:none; }

        .mde-top { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:16px; margin-bottom:24px; }
        .mde-titulo { display:flex; align-items:center; gap:10px; }
        .mde h1 { font-size:28px; font-weight:700; }
        .mde-flecha { width:36px; height:36px; border-radius:10px; border:1px solid var(--borde); background:#fff; color:#475569;
                      display:inline-flex; align-items:center; justify-content:center; }
        .mde-flecha:hover { border-color:var(--acento); color:var(--acento); }
        .mde-sub { color:var(--tenue); margin:6px 0 0; }
        .mde-filtro { display:inline-flex; align-items:center; gap:6px; background:var(--acento-suave); color:var(--acento); border-radius:999px;
                      padding:3px 6px 3px 12px; font-size:13px; font-weight:600; margin-top:8px; }
        .mde-filtro a { width:20px; height:20px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; color:var(--acento); }
        .mde-filtro a:hover { background:#fff; }
        .mde-acciones { display:flex; flex-wrap:wrap; gap:8px; }
        .mde-btn { display:inline-flex; align-items:center; gap:7px; height:40px; padding:0 15px; border-radius:10px; font-size:14px; font-weight:600;
                   border:1px solid #d1d5db; background:#fff; color:#374151; cursor:pointer; white-space:nowrap; transition:all .15s; }
        .mde-btn:hover { border-color:var(--acento); color:var(--acento); }

        .mde-kpis { display:grid; grid-template-columns:repeat(4, minmax(0,1fr)); gap:16px; margin-bottom:22px; }
        @media (max-width: 991px) { .mde-kpis { grid-template-columns:repeat(2, minmax(0,1fr)); } }
        .mde-kpi { background:#fff; border:1px solid var(--borde); border-radius:14px; padding:16px 18px; }
        .mde-kpi--oscuro { background:#0f172a; border-color:#0f172a; }
        .mde-kpi span { display:block; font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:var(--tenue); }
        .mde-kpi--oscuro span { color:#94a3b8; }
        .mde-kpi strong { display:block; font-size:24px; font-weight:800; margin-top:6px; font-variant-numeric:tabular-nums; color:var(--texto); }
        .mde-kpi--oscuro strong { color:#fff; }
        .mde-kpi small { color:var(--tenue); font-size:12.5px; }
        .mde-kpi--oscuro small { color:#94a3b8; }
        .mde-progreso { height:6px; border-radius:999px; background:#eef2f7; overflow:hidden; margin:8px 0 4px; }
        .mde-progreso div { height:100%; background:#2563eb; border-radius:999px; transition:width .3s; }

        .mde-panel { background:#fff; border:1px solid var(--borde); border-radius:16px; box-shadow:0 1px 2px rgba(16,24,40,.04); }
        .mde-barra { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; padding:14px 16px; border-bottom:1px solid var(--borde); }
        .mde-tabs { display:inline-flex; flex-wrap:wrap; background:#f1f5f9; border-radius:10px; padding:3px; gap:2px; }
        .mde-tabs a { display:inline-flex; align-items:center; gap:6px; padding:5px 12px; border-radius:8px; font-size:13px; font-weight:600; color:#475569; }
        .mde-tabs a.activo { background:#fff; color:var(--texto); box-shadow:0 1px 2px rgba(0,0,0,.08); }
        .mde-tabs small { background:#e2e8f0; color:#475569; border-radius:999px; padding:0 7px; font-size:11.5px; }
        .mde-tabs a.activo small { background:var(--acento-suave); color:var(--acento); }
        .mde-herramientas { display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
        .mde-input { height:38px; padding:0 12px; border:1px solid #d1d5db; border-radius:10px; background:#fff; font-size:14px; color:var(--texto); box-shadow:none; }
        .mde-input:focus { outline:none; border-color:var(--acento); box-shadow:0 0 0 3px rgba(79,70,229,.15); }
        .mde-buscar { position:relative; }
        .mde-buscar .fa-search { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--tenue); }
        .mde-buscar .mde-input { padding-left:34px; width:240px; }
        .mde-link { background:none; border:0; padding:0; color:var(--acento); font-weight:600; font-size:13px; cursor:pointer; }

        .mde-tabla-wrap { overflow-x:auto; transition:opacity .15s; }
        .mde-cargando { opacity:.5; pointer-events:none; }
        .mde-tabla { width:100%; border-collapse:separate; border-spacing:0; margin:0; }
        .mde-tabla th { font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:.04em; color:var(--tenue); background:#f8fafc;
                        padding:11px 14px; border-bottom:1px solid var(--borde); text-align:left; white-space:nowrap; }
        .mde-tabla td { padding:12px 14px; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
        .mde-tabla .num { text-align:right; font-variant-numeric:tabular-nums; white-space:nowrap; }
        .mde-tabla tbody tr:hover { background:#fafaff; }
        .mde-tabla tr.grupo td { background:#f8fafc; font-weight:700; font-size:13.5px; border-bottom:1px solid var(--borde); }
        .mde-tabla tr.grupo td .mde-meta { display:inline; margin-left:6px; }
        .mde-tabla tfoot td { font-weight:800; border-top:2px solid var(--borde); border-bottom:0; background:#fcfcfd; }
        .mde-gasto { font-weight:600; color:var(--texto); }
        .mde-gasto:hover { color:var(--acento); }
        .mde-meta { display:block; color:var(--tenue); font-size:12.5px; margin-top:2px; }
        .mde-nota { display:inline-flex; gap:5px; align-items:baseline; color:#92400e; background:#fffbeb; border-radius:6px; padding:1px 7px; font-size:12px; margin-top:4px; }
        .mde-tag { display:inline-block; padding:2px 9px; border-radius:999px; font-size:12px; font-weight:600; background:#f1f5f9; color:#334155; white-space:nowrap; }
        .mde-cuota { font-size:12.5px; color:var(--tenue); white-space:nowrap; }
        .mde-estado { display:inline-flex; align-items:center; gap:6px; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:600;
                      white-space:nowrap; border:1px solid transparent; background:none; }
        .mde-estado::before { content:''; width:6px; height:6px; border-radius:50%; background:currentColor; }
        .mde-estado.verde { background:#ecfdf5; color:#047857; } .mde-estado.ambar { background:#fffbeb; color:#b45309; }
        .mde-estado.azul { background:#eff6ff; color:#1d4ed8; } .mde-estado.gris { background:#f1f5f9; color:#475569; }
        button.mde-estado { cursor:pointer; transition:all .15s; }
        button.mde-estado:hover { border-color:currentColor; }
        .mde-iconos { display:flex; gap:4px; justify-content:flex-end; }
        .mde-icono { width:32px; height:32px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#64748b; }
        .mde-icono:hover { background:var(--acento-suave); color:var(--acento); }
        .mde-vacio { text-align:center; padding:56px 20px; color:var(--tenue); }
        [x-cloak] { display:none !important; }

        @media (max-width: 767px) {
            .mde-buscar .mde-input { width:100%; }
            .mde-herramientas, .mde-buscar { width:100%; }
            .mde-tabla thead { display:none; }
            .mde-tabla, .mde-tabla tbody, .mde-tabla tfoot, .mde-tabla tr, .mde-tabla td { display:block; width:100%; }
            .mde-tabla tr { padding:12px 16px; border-bottom:1px solid var(--borde); }
            .mde-tabla td { border:0; padding:4px 0; display:flex; justify-content:space-between; gap:12px; text-align:right; }
            .mde-tabla td::before { content:attr(data-label); color:var(--tenue); font-size:12.5px; text-align:left; }
            .mde-tabla td.mde-celda-gasto { display:block; text-align:left; padding-bottom:8px; }
            .mde-tabla td.mde-celda-gasto::before, .mde-tabla tr.grupo td::before, .mde-tabla tfoot td::before { content:none; }
            .mde-tabla tr.grupo td { background:none; padding:0; }
            .mde-tabla tfoot td:empty { display:none; }
            .mde-iconos { justify-content:flex-start; }
        }
        @media print {
            .mde-acciones, .mde-flecha, .mde-herramientas, .mde-iconos, .mde-filtro a { display:none !important; }
            .mde { padding:0; }
        }
    </style>

    {{-- Encabezado --}}
    <div class="mde-top">
        <div>
            <div class="mde-titulo">
                <a href="{{ $this->urlMes($mesAnterior, $estado) }}" class="mde-flecha" title="Mes anterior" aria-label="Mes anterior"><i class="fa fa-chevron-left"></i></a>
                <h1>{{ $tituloMes }}</h1>
                <a href="{{ $this->urlMes($mesSiguiente, $estado) }}" class="mde-flecha" title="Mes siguiente" aria-label="Mes siguiente"><i class="fa fa-chevron-right"></i></a>
            </div>
            <p class="mde-sub">Cuotas del mes</p>
            @if($filtroTipo)
                <span class="mde-filtro">
                    {{ \App\Livewire\Admin\MovimientoDetalle\Mes::FILTROS[$filtroTipo][2] }}: {{ ucwords($this->nombreFiltro ?? '—') }}
                    <a href="{{ url('movimientodetalles/mes/' . $periodo . '/0') }}" title="Quitar filtro" aria-label="Quitar filtro"><i class="fa fa-times"></i></a>
                </span>
            @endif
        </div>
        <div class="mde-acciones">
            <a href="{{ url('movimientodetalles/mesResumen/' . $periodo) }}" class="mde-btn"><i class="fa fa-pie-chart"></i> Resumen</a>
            <a href="{{ url('movimientos/periodos') }}" class="mde-btn"><i class="fa fa-bar-chart"></i> Períodos</a>
            <a href="{{ url('movimientos') }}" class="mde-btn"><i class="fa fa-list-ul"></i> Movimientos</a>
        </div>
    </div>

    {{-- Resumen --}}
    <div class="mde-kpis">
        <div class="mde-kpi mde-kpi--oscuro">
            <span>Total del mes</span>
            <strong>{{ $clp($resumen->total) }}</strong>
            <small>{{ $resumen->cuotas }} {{ $resumen->cuotas == 1 ? 'cuota' : 'cuotas' }}</small>
        </div>
        <div class="mde-kpi">
            <span>Tu parte</span>
            <strong>{{ $clp($resumen->mio) }}</strong>
            <small>{{ $resumen->total > 0 ? round($resumen->mio / $resumen->total * 100) : 0 }}% del total</small>
        </div>
        <div class="mde-kpi">
            <span>{{ ucfirst($estadoConfirmado->descripcion ?? 'Confirmado') }}</span>
            <strong>{{ $clp($resumen->confirmado) }}</strong>
            <div class="mde-progreso"><div style="width: {{ $pctConfirmado }}%"></div></div>
            <small>{{ $pctConfirmado }}% · {{ $resumen->confirmadas }} de {{ $resumen->cuotas }} cuotas</small>
        </div>
        <div class="mde-kpi">
            <span>{{ ucfirst($estadoActivo->descripcion ?? 'Pendiente') }}</span>
            <strong>{{ $clp($resumen->activo) }}</strong>
            <small>{{ $resumen->activas }} {{ $resumen->activas == 1 ? 'cuota por confirmar' : 'cuotas por confirmar' }}</small>
        </div>
    </div>

    <div class="mde-panel">
        {{-- Estados y herramientas --}}
        <div class="mde-barra">
            <div class="mde-tabs" role="tablist">
                <a href="{{ $this->urlMes($periodo, 0) }}" role="tab" class="{{ $estado === 0 ? 'activo' : '' }}"
                   wire:click.prevent="$set('estado', 0)">Todos <small>{{ $resumen->cuotas }}</small></a>
                @foreach($this->estados as $e)
                    <a href="{{ $this->urlMes($periodo, $e->id) }}" role="tab" wire:key="tab-{{ $e->id }}"
                       class="{{ $estado === $e->id ? 'activo' : '' }}"
                       wire:click.prevent="$set('estado', {{ $e->id }})">{{ ucwords($e->descripcion) }} <small>{{ $porEstado[$e->id]->cuotas ?? 0 }}</small></a>
                @endforeach
            </div>
            <div class="mde-herramientas">
                <div class="mde-buscar">
                    <i class="fa fa-search"></i>
                    <input type="search" x-ref="buscar" class="mde-input" placeholder="Buscar gasto, nota, categoría…" maxlength="70"
                           value="{{ $buscar }}" wire:model.live.debounce.350ms="buscar" autocomplete="off">
                </div>
                <select class="mde-input" wire:model.live="agrupar" aria-label="Agrupar">
                    <option value="" @selected($agrupar === '')>Sin agrupar</option>
                    <option value="categoria" @selected($agrupar === 'categoria')>Agrupar por categoría</option>
                    <option value="medio" @selected($agrupar === 'medio')>Agrupar por medio de pago</option>
                </select>
                <select class="mde-input" wire:model.live="orden" aria-label="Ordenar">
                    <option value="descripcion" @selected($orden === 'descripcion')>Orden: nombre</option>
                    <option value="monto" @selected($orden === 'monto')>Orden: monto mayor</option>
                    <option value="categoria" @selected($orden === 'categoria')>Orden: categoría</option>
                </select>
                <button type="button" class="mde-btn" style="height:38px" @click="descargarCsv()" :disabled="!csv.length" title="Descargar lo que ves en CSV (Excel)">
                    <i class="fa fa-download"></i> CSV
                </button>
                <button type="button" class="mde-btn" style="height:38px" onclick="window.print()" title="Imprimir"><i class="fa fa-print"></i></button>
            </div>
        </div>

        @if($conMontos->isNotEmpty())
            <div style="padding:8px 16px 0;text-align:right">
                <button type="button" class="mde-link" @click="verOtros = !verOtros">
                    <i class="fa" :class="verOtros ? 'fa-eye-slash' : 'fa-users'"></i>
                    <span x-text="verOtros ? 'Ocultar participantes' : 'Ver participantes'">Ver participantes</span>
                </button>
            </div>
        @endif

        <div class="mde-tabla-wrap" wire:loading.class="mde-cargando" wire:target="estado,buscar,agrupar,orden">
            @if($cuotas->isEmpty())
                <div class="mde-vacio">
                    <i class="fa fa-inbox" style="font-size:34px;color:#cbd5e1"></i>
                    <p style="margin-top:10px">
                        @if($buscar !== '')
                            No hay cuotas que coincidan con “{{ $buscar }}”.
                            <button type="button" class="mde-link" wire:click="$set('buscar', '')">Limpiar búsqueda</button>
                        @else
                            No hay cuotas en este mes{{ $estado !== 0 ? ' con ese estado' : '' }}.
                        @endif
                    </p>
                </div>
            @else
                <table class="mde-tabla">
                    <thead>
                        <tr>
                            <th>Gasto</th>
                            <th>Categoría</th>
                            <th>Medio de pago</th>
                            <th class="num">Monto</th>
                            <th class="num">Tu parte</th>
                            @foreach($conMontos as $u)
                                <th class="num" x-show="verOtros" x-cloak>{{ $nombres[$u] }}</th>
                            @endforeach
                            <th>Estado</th>
                            <th class="num"><span class="sr-only">Acciones</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grupos as $grupo => $filas)
                            @if($agrupar !== '')
                                <tr class="grupo" wire:key="grupo-{{ md5($grupo) }}">
                                    <td colspan="3">{{ ucwords($grupo) }} <span class="mde-meta">{{ $filas->count() }} {{ $filas->count() == 1 ? 'cuota' : 'cuotas' }}</span></td>
                                    <td class="num">{{ $clp($filas->sum('total')) }}</td>
                                    <td class="num">{{ $clp($filas->sum('user1_monto')) }}</td>
                                    @foreach($conMontos as $u)
                                        <td class="num" x-show="verOtros" x-cloak>{{ $clp($filas->sum("user{$u}_monto")) }}</td>
                                    @endforeach
                                    <td colspan="2"></td>
                                </tr>
                            @endif
                            @foreach($filas as $c)
                                @php $alternable = in_array((int) $c->estado_id, [1, 4], true); @endphp
                                <tr wire:key="cuota-{{ $c->id }}">
                                    <td class="mde-celda-gasto">
                                        <a href="{{ url('movimientodetalles/show/' . $c->movimiento_id) }}" class="mde-gasto">{{ ucwords($c->movimiento_descripcion) }}</a>
                                        <span class="mde-cuota">
                                            · {{ (int) $c->plazo === 0 ? 'Recurrente' : 'Cuota ' . $c->cuota_numero . ' de ' . $c->cuota_total }}
                                        </span>
                                        <span class="mde-meta">{{ ucwords($c->proveedor_descripcion ?? '') }}</span>
                                        @if($c->observacion)
                                            <span class="mde-nota"><i class="fa fa-sticky-note-o"></i> {{ $c->observacion }}</span>
                                        @endif
                                    </td>
                                    <td data-label="Categoría"><span class="mde-tag">{{ ucwords($c->categoria_descripcion ?? '—') }}</span></td>
                                    <td data-label="Medio de pago">{{ ucwords($c->medio_pago_descripcion ?? '—') }}</td>
                                    <td data-label="Monto" class="num"><strong>{{ $clp($c->total) }}</strong></td>
                                    <td data-label="Tu parte" class="num">{{ $clp($c->user1_monto) }}</td>
                                    @foreach($conMontos as $u)
                                        <td data-label="{{ $nombres[$u] }}" class="num" x-show="verOtros" x-cloak>{{ $clp($c->{"user{$u}_monto"}) }}</td>
                                    @endforeach
                                    <td data-label="Estado">
                                        @if($alternable)
                                            <button type="button" class="mde-estado {{ $coloresEstado[$c->estado_id] ?? 'gris' }}"
                                                    wire:click="alternarConfirmado({{ $c->id }})" wire:loading.attr="disabled" wire:target="alternarConfirmado({{ $c->id }})"
                                                    title="{{ (int) $c->estado_id === 4 ? 'Clic para volver a ' . ($estadoActivo->descripcion ?? 'activo') : 'Clic para marcar como ' . ($estadoConfirmado->descripcion ?? 'confirmado') }}">
                                                <span wire:loading.remove wire:target="alternarConfirmado({{ $c->id }})">{{ ucwords($c->estado_descripcion ?? '—') }}</span>
                                                <span wire:loading wire:target="alternarConfirmado({{ $c->id }})"><i class="fa fa-spinner fa-spin"></i></span>
                                            </button>
                                        @else
                                            <span class="mde-estado {{ $coloresEstado[$c->estado_id] ?? 'gris' }}">{{ ucwords($c->estado_descripcion ?? '—') }}</span>
                                        @endif
                                    </td>
                                    <td class="num">
                                        <div class="mde-iconos">
                                            <a href="{{ url('movimientodetalles/edit/' . $c->movimiento_id . '/' . $c->id . '/' . $estado) }}" class="mde-icono" title="Editar cuota"><i class="fa fa-pencil"></i></a>
                                            <a href="{{ url('movimientodetalles/show/' . $c->movimiento_id) }}" class="mde-icono" title="Todas las cuotas del gasto"><i class="fa fa-list-ul"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3">Total {{ $estado !== 0 || $buscar !== '' ? 'de lo mostrado' : 'del mes' }} · {{ $cuotas->count() }} {{ $cuotas->count() == 1 ? 'cuota' : 'cuotas' }}</td>
                            <td class="num">{{ $clp($cuotas->sum('total')) }}</td>
                            <td class="num">{{ $clp($cuotas->sum('user1_monto')) }}</td>
                            @foreach($conMontos as $u)
                                <td class="num" x-show="verOtros" x-cloak>{{ $clp($cuotas->sum("user{$u}_monto")) }}</td>
                            @endforeach
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            @endif
        </div>
    </div>
</div>
