@php
    $f = $this->filtros;
    $r = $this->resumenMes;
    $mesesCortos = ['ene','feb','mar','abr','may','jun','jul','ago','sep','oct','nov','dic'];
    $mesesLargos = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    $mes = fn ($fecha) => $fecha ? $mesesCortos[\Illuminate\Support\Carbon::parse($fecha)->month - 1] . ' ' . \Illuminate\Support\Carbon::parse($fecha)->year : null;
    $clp = fn ($n) => '$' . number_format((float) $n, 0, ',', '.');
    $coloresEstado = [1 => 'verde', 3 => 'ambar', 4 => 'azul'];
    $flecha = fn ($col) => $orden === $col ? ($dir === 'asc' ? 'fa-sort-asc' : 'fa-sort-desc') : 'fa-sort';
@endphp

<div class="mcl">
    <style>
        .mcl { --acento:#4f46e5; --acento-suave:#eef2ff; --borde:#e5e7eb; --texto:#111827; --tenue:#6b7280;
               color:var(--texto); font-size:14.5px; padding:32px 0 56px; }
        .mcl *, .mcl *::before, .mcl *::after { box-sizing:border-box; }
        .mcl h1, .mcl h2 { margin:0; color:var(--texto); text-transform:none; letter-spacing:normal; }
        .mcl a:hover { text-decoration:none; }

        .mcl-top { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:16px; margin-bottom:24px; }
        .mcl h1 { font-size:28px; font-weight:700; }
        .mcl-sub { color:var(--tenue); margin:6px 0 0; }
        .mcl-acciones { display:flex; flex-wrap:wrap; gap:8px; }
        .mcl-btn { display:inline-flex; align-items:center; gap:7px; height:40px; padding:0 15px; border-radius:10px; font-size:14px;
                   font-weight:600; border:1px solid #d1d5db; background:#fff; color:#374151; cursor:pointer; transition:all .15s; white-space:nowrap; }
        .mcl-btn:hover { border-color:var(--acento); color:var(--acento); }
        .mcl-btn--primario { background:var(--acento); border-color:var(--acento); color:#fff; box-shadow:0 4px 14px rgba(79,70,229,.3); }
        .mcl-btn--primario:hover { background:#4338ca; color:#fff; }

        .mcl-kpis { display:grid; grid-template-columns:repeat(4, minmax(0,1fr)); gap:16px; margin-bottom:22px; }
        @media (max-width: 991px) { .mcl-kpis { grid-template-columns:repeat(2, minmax(0,1fr)); } }
        .mcl-kpi { background:#fff; border:1px solid var(--borde); border-radius:14px; padding:16px 18px; }
        .mcl-kpi--oscuro { background:#0f172a; border-color:#0f172a; }
        .mcl-kpi span { display:block; font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:.05em; color:var(--tenue); }
        .mcl-kpi--oscuro span { color:#94a3b8; }
        .mcl-kpi strong { display:block; font-size:24px; font-weight:800; margin-top:6px; font-variant-numeric:tabular-nums; color:var(--texto); }
        .mcl-kpi--oscuro strong { color:#fff; }
        .mcl-kpi small { color:var(--tenue); font-size:12.5px; }
        .mcl-kpi--oscuro small { color:#94a3b8; }

        .mcl-panel { background:#fff; border:1px solid var(--borde); border-radius:16px; box-shadow:0 1px 2px rgba(16,24,40,.04); }
        .mcl-filtros { display:grid; grid-template-columns:minmax(200px,2fr) repeat(4, minmax(130px,1fr)) auto; gap:10px; padding:16px; border-bottom:1px solid var(--borde); }
        @media (max-width: 991px) { .mcl-filtros { grid-template-columns:1fr 1fr; } .mcl-filtros .mcl-buscar { grid-column:1 / -1; } }
        .mcl-input { width:100%; height:40px; padding:0 12px; border:1px solid #d1d5db; border-radius:10px; background:#fff; font-size:14px; color:var(--texto); box-shadow:none; }
        .mcl-input:focus { outline:none; border-color:var(--acento); box-shadow:0 0 0 3px rgba(79,70,229,.15); }
        .mcl-buscar { position:relative; }
        .mcl-buscar .fa-search { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--tenue); }
        .mcl-buscar .mcl-input { padding-left:34px; padding-right:34px; }
        .mcl-buscar kbd { position:absolute; right:10px; top:50%; transform:translateY(-50%); background:#f1f5f9; color:#64748b; border:1px solid #cbd5e1; border-radius:4px; padding:0 5px; font-size:11px; box-shadow:none; }

        .mcl-barra { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; padding:12px 16px; border-bottom:1px solid var(--borde); }
        .mcl-segmento { display:inline-flex; background:#f1f5f9; border-radius:10px; padding:3px; }
        .mcl-segmento a { display:inline-block; border:0; background:transparent; padding:5px 12px; border-radius:8px; font-size:13px; font-weight:600; color:#475569; cursor:pointer; }
        .mcl-segmento a.activo { background:#fff; color:var(--texto); box-shadow:0 1px 2px rgba(0,0,0,.08); }
        .mcl-conteo { color:var(--tenue); font-size:13.5px; display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
        .mcl-conteo strong { color:var(--texto); }
        .mcl-link { background:none; border:0; padding:0; color:var(--acento); font-weight:600; font-size:13px; cursor:pointer; }

        .mcl-tabla-wrap { overflow-x:auto; transition:opacity .15s; }
        .mcl-cargando { opacity:.5; pointer-events:none; }
        .mcl-tabla { width:100%; border-collapse:separate; border-spacing:0; margin:0; }
        .mcl-tabla th { font-size:12px; font-weight:600; text-transform:uppercase; letter-spacing:.04em; color:var(--tenue);
                        background:#f8fafc; padding:11px 14px; border-bottom:1px solid var(--borde); text-align:left; white-space:nowrap; }
        .mcl-tabla th a { color:inherit; display:inline-flex; gap:6px; align-items:center; }
        .mcl-tabla th a:hover, .mcl-tabla th a.activo { color:var(--texto); }
        .mcl-tabla td { padding:13px 14px; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
        .mcl-tabla tbody tr { transition:background .12s; }
        .mcl-tabla tbody tr:hover { background:#fafaff; }
        .mcl-tabla .num { text-align:right; font-variant-numeric:tabular-nums; }
        .mcl-desc { font-weight:600; color:var(--texto); }
        .mcl-desc:hover { color:var(--acento); }
        .mcl-meta { display:block; color:var(--tenue); font-size:12.5px; margin-top:2px; }
        .mcl-tag { display:inline-block; padding:2px 9px; border-radius:999px; font-size:12px; font-weight:600; background:#f1f5f9; color:#334155; white-space:nowrap; }
        .mcl-estado { display:inline-flex; align-items:center; gap:6px; padding:3px 10px; border-radius:999px; font-size:12px; font-weight:600; white-space:nowrap; }
        .mcl-estado::before { content:''; width:6px; height:6px; border-radius:50%; background:currentColor; }
        .mcl-estado.verde { background:#ecfdf5; color:#047857; } .mcl-estado.ambar { background:#fffbeb; color:#b45309; }
        .mcl-estado.azul { background:#eff6ff; color:#1d4ed8; } .mcl-estado.gris { background:#f1f5f9; color:#475569; }
        .mcl-avance { min-width:130px; }
        .mcl-avance-barra { height:6px; border-radius:999px; background:#eef2f7; overflow:hidden; margin-top:6px; }
        .mcl-avance-barra div { height:100%; background:var(--acento); border-radius:999px; }
        .mcl-total { font-weight:700; }
        .mcl-iconos { display:flex; gap:4px; justify-content:flex-end; }
        .mcl-icono { width:32px; height:32px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center; color:#64748b; border:1px solid transparent; }
        .mcl-icono:hover { background:var(--acento-suave); color:var(--acento); }

        .mcl-vacio { text-align:center; padding:56px 20px; color:var(--tenue); }
        .mcl-vacio .fa { font-size:34px; color:#cbd5e1; margin-bottom:12px; }
        .mcl-vacio h2 { font-size:17px; font-weight:700; margin-bottom:6px; }

        .mcl-pie { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; padding:14px 16px; }
        .mcl-paginas { display:flex; gap:4px; flex-wrap:wrap; }
        .mcl-paginas a, .mcl-paginas span { min-width:34px; height:34px; padding:0 8px; border-radius:8px; display:inline-flex; align-items:center; justify-content:center;
                                             font-size:13.5px; font-weight:600; color:#374151; border:1px solid var(--borde); background:#fff; }
        .mcl-paginas a:hover { border-color:var(--acento); color:var(--acento); }
        .mcl-paginas .actual { background:var(--acento); border-color:var(--acento); color:#fff; }
        .mcl-paginas .off { color:#cbd5e1; }

        /* Móvil: cada fila se muestra como tarjeta */
        @media (max-width: 767px) {
            .mcl-tabla thead { display:none; }
            .mcl-tabla, .mcl-tabla tbody, .mcl-tabla tr, .mcl-tabla td { display:block; width:100%; }
            .mcl-tabla tr { padding:12px 16px; border-bottom:1px solid var(--borde); }
            .mcl-tabla td { border:0; padding:4px 0; display:flex; justify-content:space-between; gap:12px; text-align:right; }
            .mcl-tabla td::before { content:attr(data-label); color:var(--tenue); font-size:12.5px; text-align:left; }
            .mcl-tabla td.mcl-celda-desc { display:block; text-align:left; padding-bottom:8px; }
            .mcl-tabla td.mcl-celda-desc::before { content:none; }
            .mcl-iconos { justify-content:flex-start; margin-top:6px; }
        }
    </style>

    {{-- Encabezado --}}
    <div class="mcl-top">
        <div>
            <h1>Movimientos</h1>
            <p class="mcl-sub">Tus gastos en cuotas y recurrentes.</p>
        </div>
        <div class="mcl-acciones">
            <a href="{{ url('movimientodetalles/mes/' . $r->mes_actual->toDateString() . '/0') }}" class="mcl-btn">
                <i class="fa fa-calendar"></i> Ver {{ $mesesLargos[$r->mes_actual->month - 1] }}
            </a>
            <a href="{{ url('movimientos/exportar') }}" class="mcl-btn"><i class="fa fa-download"></i> Exportar</a>
            <a href="{{ url('movimientos/create') }}" class="mcl-btn mcl-btn--primario"><i class="fa fa-plus"></i> Nuevo movimiento</a>
        </div>
    </div>

    {{-- Resumen del mes --}}
    <div class="mcl-kpis">
        <div class="mcl-kpi mcl-kpi--oscuro">
            <span>Cuotas de {{ $mesesLargos[$r->mes_actual->month - 1] }}</span>
            <strong>{{ $clp($r->total_actual) }}</strong>
            <small>{{ $r->cuotas_actual }} {{ $r->cuotas_actual == 1 ? 'cuota' : 'cuotas' }}</small>
        </div>
        <div class="mcl-kpi">
            <span>Tu parte este mes</span>
            <strong>{{ $clp($r->mio_actual) }}</strong>
            <small>según el reparto de cada gasto</small>
        </div>
        <div class="mcl-kpi">
            <span>{{ ucfirst($mesesLargos[$r->mes_siguiente->month - 1]) }}</span>
            <strong>{{ $clp($r->total_siguiente) }}</strong>
            @php $dif = $r->total_siguiente - $r->total_actual; @endphp
            <small>
                @if($dif == 0) igual que este mes
                @else <i class="fa {{ $dif < 0 ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i> {{ $clp(abs($dif)) }} {{ $dif < 0 ? 'menos' : 'más' }} que este mes
                @endif
            </small>
        </div>
        <div class="mcl-kpi">
            <span>{{ $vigencia === 'vigentes' ? 'Movimientos vigentes' : 'Movimientos listados' }}</span>
            <strong>{{ number_format($totales->cantidad, 0, ',', '.') }}</strong>
            <small>{{ $clp($totales->total) }} en total</small>
        </div>
    </div>

    <div class="mcl-panel">

        {{-- Filtros: formulario GET para que también funcione sin JavaScript --}}
        <form method="GET" action="{{ url('movimientos') }}" id="mcl-form-filtros" class="mcl-filtros" wire:submit="$refresh" x-data
              @keydown.window.slash="if (!['INPUT','SELECT','TEXTAREA'].includes($event.target.tagName)) { $event.preventDefault(); $refs.buscar.focus(); }">
            <div class="mcl-buscar">
                <i class="fa fa-search"></i>
                <input type="search" name="buscar" x-ref="buscar" class="mcl-input" placeholder="Buscar por descripción, proveedor o categoría"
                       value="{{ $buscar }}" wire:model.live.debounce.350ms="buscar" autocomplete="off" maxlength="70">
                <kbd>/</kbd>
            </div>
            <select name="tipo" class="mcl-input" wire:model.live="tipo" aria-label="Tipo de gasto">
                <option value="">Todos los tipos</option>
                @foreach($f['tipos'] as $t)
                    <option value="{{ $t->id }}" @selected((string) $tipo === (string) $t->id)>{{ ucwords($t->descripcion) }}</option>
                @endforeach
            </select>
            <select name="categoria" class="mcl-input" wire:model.live="categoria" aria-label="Categoría">
                <option value="">{{ $tipo === '' ? 'Todas las categorías' : 'Todas las categorías del tipo' }}</option>
                @include('admin.partials.opciones-categoria', ['grupos' => $f['gruposCategoria'], 'seleccionada' => $categoria])
            </select>
            <select name="medio" class="mcl-input" wire:model.live="medio" aria-label="Medio de pago">
                <option value="">Todos los medios de pago</option>
                @foreach($f['medios'] as $m)
                    <option value="{{ $m->id }}" @selected((string) $medio === (string) $m->id)>{{ ucwords($m->descripcion) }}</option>
                @endforeach
            </select>
            <select name="estado" class="mcl-input" wire:model.live="estado" aria-label="Estado">
                <option value="">Todos los estados</option>
                @foreach($f['estados'] as $e)
                    <option value="{{ $e->id }}" @selected((string) $estado === (string) $e->id)>{{ ucwords($e->descripcion) }}</option>
                @endforeach
            </select>
            <input type="hidden" name="vigencia" value="{{ $vigencia }}">
            <input type="hidden" name="orden" value="{{ $orden }}">
            <input type="hidden" name="dir" value="{{ $dir }}">
            <noscript><button type="submit" class="mcl-btn">Filtrar</button></noscript>
        </form>

        {{-- Vigencia y conteo --}}
        <div class="mcl-barra">
            <div class="mcl-segmento" role="tablist">
                @foreach(['vigentes' => 'Vigentes', 'terminados' => 'Terminados', 'todos' => 'Todos'] as $valor => $texto)
                    <a href="{{ $this->urlCon(['vigencia' => $valor, 'page' => 1]) }}" role="tab"
                       class="{{ $vigencia === $valor ? 'activo' : '' }}"
                       aria-selected="{{ $vigencia === $valor ? 'true' : 'false' }}"
                       wire:click.prevent="$set('vigencia', '{{ $valor }}')">{{ $texto }}</a>
                @endforeach
            </div>
            <div class="mcl-conteo">
                <span wire:loading.delay><i class="fa fa-spinner fa-spin"></i></span>
                <span>
                    <strong>{{ number_format($totales->cantidad, 0, ',', '.') }}</strong>
                    {{ $totales->cantidad == 1 ? 'movimiento' : 'movimientos' }} · <strong>{{ $clp($totales->total) }}</strong>
                </span>
                @if($this->hayFiltros())
                    <a href="{{ url('movimientos') }}" class="mcl-link" wire:click.prevent="limpiarFiltros"><i class="fa fa-times"></i> Limpiar filtros</a>
                @endif
            </div>
        </div>

        {{-- Tabla --}}
        <div class="mcl-tabla-wrap" wire:loading.class="mcl-cargando" wire:target="buscar,tipo,categoria,medio,estado,vigencia,porPagina,ordenarPor,limpiarFiltros,gotoPage,nextPage,previousPage">
            @if($movimientos->isEmpty())
                <div class="mcl-vacio">
                    <i class="fa fa-inbox"></i>
                    @if($this->hayFiltros())
                        <h2>No hay movimientos con estos filtros</h2>
                        <p>Prueba con otra búsqueda o <a href="{{ url('movimientos') }}" class="mcl-link" wire:click.prevent="limpiarFiltros">limpia los filtros</a>.</p>
                    @else
                        <h2>Aún no tienes movimientos vigentes</h2>
                        <p><a href="{{ url('movimientos/create') }}" class="mcl-link">Registra tu primer gasto</a></p>
                    @endif
                </div>
            @else
                <table class="mcl-tabla">
                    <thead>
                        <tr>
                            <th><a href="{{ $this->urlCon(['orden' => 'descripcion', 'dir' => $this->dirSiguiente('descripcion'), 'page' => 1]) }}" wire:click.prevent="ordenarPor('descripcion')" class="{{ $orden === 'descripcion' ? 'activo' : '' }}">Movimiento <i class="fa {{ $flecha('descripcion') }}"></i></a></th>
                            <th>Categoría</th>
                            <th>Medio de pago</th>
                            <th><a href="{{ $this->urlCon(['orden' => 'inicio', 'dir' => $this->dirSiguiente('inicio'), 'page' => 1]) }}" wire:click.prevent="ordenarPor('inicio')" class="{{ $orden === 'inicio' ? 'activo' : '' }}">Cuotas <i class="fa {{ $flecha('inicio') }}"></i></a></th>
                            <th class="num"><a href="{{ $this->urlCon(['orden' => 'total', 'dir' => $this->dirSiguiente('total'), 'page' => 1]) }}" wire:click.prevent="ordenarPor('total')" class="{{ $orden === 'total' ? 'activo' : '' }}">Total <i class="fa {{ $flecha('total') }}"></i></a></th>
                            <th>Estado</th>
                            <th><a href="{{ $this->urlCon(['orden' => 'fecha', 'dir' => $this->dirSiguiente('fecha'), 'page' => 1]) }}" wire:click.prevent="ordenarPor('fecha')" class="{{ $orden === 'fecha' ? 'activo' : '' }}">Registro <i class="fa {{ $flecha('fecha') }}"></i></a></th>
                            <th class="num"><span class="sr-only">Acciones</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($movimientos as $m)
                            @php
                                $plazo = (int) $m->plazo;
                                $cuota = $plazo === 0 ? $m->total : ceil($m->total / $plazo);
                                $av = \App\Livewire\Admin\Movimiento\Listado::avance($m->periodo_inicio, $m->periodo_termino);
                            @endphp
                            <tr wire:key="mov-{{ $m->id }}">
                                <td class="mcl-celda-desc">
                                    <a href="{{ url('movimientodetalles/show/' . $m->id) }}" class="mcl-desc">{{ ucwords($m->descripcion) }}</a>
                                    <span class="mcl-meta">
                                        {{ ucwords($m->proveedor_descripcion ?? '—') }}
                                        @if($m->tipo_gasto_descripcion) · {{ ucwords($m->tipo_gasto_descripcion) }} @endif
                                    </span>
                                </td>
                                <td data-label="Categoría"><span class="mcl-tag">{{ ucwords($m->categoria_gasto_descripcion ?? '—') }}</span></td>
                                <td data-label="Medio de pago">{{ ucwords($m->medio_pago_descripcion ?? '—') }}</td>
                                <td data-label="Cuotas" class="mcl-avance">
                                    @if($plazo === 0)
                                        <span>Indefinido</span>
                                        <span class="mcl-meta">desde {{ $mes($m->periodo_inicio) }}</span>
                                    @elseif($av)
                                        <span>{{ $av[0] }} de {{ $av[1] }}</span>
                                        <span class="mcl-meta">{{ $mes($m->periodo_inicio) }} → {{ $mes($m->periodo_termino) }}</span>
                                        <div class="mcl-avance-barra" title="{{ $av[0] }} de {{ $av[1] }} cuotas">
                                            <div style="width: {{ round($av[0] / $av[1] * 100) }}%"></div>
                                        </div>
                                    @else
                                        <span>{{ $plazo }} {{ $plazo === 1 ? 'cuota' : 'cuotas' }}</span>
                                        <span class="mcl-meta">desde {{ $mes($m->periodo_inicio) }}</span>
                                    @endif
                                </td>
                                <td data-label="Total" class="num">
                                    <span class="mcl-total">{{ $clp($m->total) }}</span>
                                    @if($plazo !== 1)
                                        <span class="mcl-meta">{{ $clp($cuota) }} / mes</span>
                                    @endif
                                </td>
                                <td data-label="Estado">
                                    <span class="mcl-estado {{ $coloresEstado[$m->estado_id] ?? 'gris' }}">{{ ucwords($m->estado_descripcion ?? '—') }}</span>
                                </td>
                                <td data-label="Registro">
                                    {{ $m->fecha ? \Illuminate\Support\Carbon::parse($m->fecha)->format('d-m-Y') : ($m->created_at ? $m->created_at->format('d-m-Y') : '—') }}
                                    @if($m->created_at)
                                        <span class="mcl-meta">{{ $m->created_at->format('H:i') }}</span>
                                    @endif
                                </td>
                                <td class="num">
                                    <div class="mcl-iconos">
                                        <a href="{{ url('movimientodetalles/show/' . $m->id) }}" class="mcl-icono" title="Ver cuotas"><i class="fa fa-list-ul"></i></a>
                                        <a href="{{ url('movimientos/show/' . $m->id) }}" class="mcl-icono" title="Ver detalle"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('movimientos/edit/' . $m->id) }}" class="mcl-icono" title="Editar"><i class="fa fa-pencil"></i></a>
                                        <a href="{{ url('movimientos/copiar/' . $m->id) }}" class="mcl-icono" title="Copiar"><i class="fa fa-clone"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        {{-- Pie: por página y paginación --}}
        @if($totales->cantidad > 0)
            <div class="mcl-pie">
                <div class="mcl-conteo">
                    Mostrando {{ $movimientos->firstItem() }}–{{ $movimientos->lastItem() }} de {{ $movimientos->total() }}
                    <select name="por_pagina" form="mcl-form-filtros" class="mcl-input" style="width:auto;height:34px" wire:model.live="porPagina" aria-label="Filas por página">
                        @foreach($opcionesPorPagina as $n)
                            <option value="{{ $n }}" @selected((int) $porPagina === $n)>{{ $n }} por página</option>
                        @endforeach
                    </select>
                </div>

                @if($movimientos->hasPages())
                    @php
                        $actual = (int) $movimientos->currentPage();
                        $ultima = $movimientos->lastPage();
                        $paginas = collect([1, $actual - 1, $actual, $actual + 1, $ultima])
                            ->filter(fn ($p) => $p >= 1 && $p <= $ultima)->unique()->sort()->values();
                    @endphp
                    <nav class="mcl-paginas" aria-label="Paginación">
                        @if($movimientos->onFirstPage())
                            <span class="off"><i class="fa fa-chevron-left"></i></span>
                        @else
                            <a href="{{ $this->urlCon(['page' => $actual - 1]) }}" wire:click.prevent="previousPage" aria-label="Anterior"><i class="fa fa-chevron-left"></i></a>
                        @endif

                        @foreach($paginas as $i => $p)
                            @if($i > 0 && $p - $paginas[$i - 1] > 1)
                                <span class="off">…</span>
                            @endif
                            @if($p === $actual)
                                <span class="actual" aria-current="page">{{ $p }}</span>
                            @else
                                <a href="{{ $this->urlCon(['page' => $p]) }}" wire:click.prevent="gotoPage({{ $p }})">{{ $p }}</a>
                            @endif
                        @endforeach

                        @if($movimientos->hasMorePages())
                            <a href="{{ $this->urlCon(['page' => $actual + 1]) }}" wire:click.prevent="nextPage" aria-label="Siguiente"><i class="fa fa-chevron-right"></i></a>
                        @else
                            <span class="off"><i class="fa fa-chevron-right"></i></span>
                        @endif
                    </nav>
                @endif
            </div>
        @endif
    </div>
</div>
