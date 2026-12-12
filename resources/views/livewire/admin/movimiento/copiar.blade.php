@php
    $cat = $this->catalogos;
    $participantes = $this->participantes;
    $visiblesIniciales = collect($participantes)->keys()->filter(
        fn ($u) => $u === 1 || ! str_starts_with($participantes[$u], 'Participante') || $this->{"user{$u}_porcentaje"} !== ''
    )->values();
@endphp

<div class="mcp" x-data="copiarMovimiento(@js($visiblesIniciales), @js($original))"
     @keydown.window.ctrl.enter.prevent="$wire.guardar()"
     @keydown.window.meta.enter.prevent="$wire.guardar()">

    <style>
        .mcp { --mcp-acento:#4f46e5; --mcp-acento-suave:#eef2ff; --mcp-borde:#e5e7eb; --mcp-texto:#111827;
               --mcp-tenue:#6b7280; --mcp-fondo:#f8fafc; --mcp-ok:#059669; --mcp-alerta:#d97706; --mcp-error:#dc2626;
               color:var(--mcp-texto); font-size:15px; padding:32px 0 56px; }
        .mcp *, .mcp *::before, .mcp *::after { box-sizing:border-box; }
        .mcp h1, .mcp h2, .mcp h3 { margin:0; color:var(--mcp-texto); text-transform:none; letter-spacing:normal; }

        .mcp-top { display:flex; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; gap:16px; margin-bottom:24px; }
        .mcp-volver { display:inline-flex; align-items:center; gap:6px; color:var(--mcp-tenue); font-size:14px; margin-bottom:8px; }
        .mcp-volver:hover { color:var(--mcp-acento); text-decoration:none; }
        .mcp h1 { font-size:28px; font-weight:700; line-height:1.2; }
        .mcp-sub { color:var(--mcp-tenue); margin-top:6px; }
        .mcp-sub strong { color:var(--mcp-texto); }
        .mcp-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:600; }
        .mcp-badge--editado { background:#fef3c7; color:#92400e; }

        .mcp-grid { display:grid; grid-template-columns:minmax(0,1fr); gap:24px; align-items:start; }
        @media (min-width: 992px) { .mcp-grid { grid-template-columns:minmax(0,1fr) 340px; } .mcp-lateral { position:sticky; top:88px; } }

        .mcp-card { background:#fff; border:1px solid var(--mcp-borde); border-radius:14px; padding:22px 22px 24px;
                    box-shadow:0 1px 2px rgba(16,24,40,.04); margin-bottom:20px; }
        .mcp-card h2 { font-size:16px; font-weight:700; display:flex; align-items:center; gap:10px; margin-bottom:18px; }
        .mcp-card h2 .fa { width:30px; height:30px; border-radius:8px; background:var(--mcp-acento-suave); color:var(--mcp-acento);
                           display:inline-flex; align-items:center; justify-content:center; font-size:14px; }

        .mcp-filas { display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:16px 18px; }
        .mcp-filas .mcp-ancho { grid-column:1 / -1; }
        @media (max-width: 600px) { .mcp-filas { grid-template-columns:minmax(0,1fr); } }

        .mcp-campo label, .mcp-etiqueta { display:flex; justify-content:space-between; align-items:baseline; gap:8px;
                     font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
        .mcp-campo label small { font-weight:400; color:var(--mcp-tenue); }
        .mcp-input { width:100%; height:42px; padding:0 12px; border:1px solid #d1d5db; border-radius:10px; background:#fff;
                     font-size:15px; color:var(--mcp-texto); transition:border-color .15s, box-shadow .15s; box-shadow:none; }
        .mcp-input:focus { outline:none; border-color:var(--mcp-acento); box-shadow:0 0 0 3px rgba(79,70,229,.15); }
        .mcp-input.is-error { border-color:var(--mcp-error); }
        select.mcp-input { appearance:auto; }
        .mcp-prefijo { position:relative; }
        .mcp-prefijo > span { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--mcp-tenue); }
        .mcp-prefijo > .mcp-input { padding-left:26px; }
        .mcp-error { color:var(--mcp-error); font-size:12.5px; margin-top:5px; display:flex; gap:5px; align-items:center; }
        .mcp-ayuda { color:var(--mcp-tenue); font-size:12.5px; margin-top:5px; }

        .mcp-chips { display:flex; flex-wrap:wrap; gap:6px; margin-top:8px; }
        .mcp-chip { border:1px solid var(--mcp-borde); background:#fff; color:#374151; border-radius:999px; padding:3px 11px;
                    font-size:12.5px; cursor:pointer; transition:all .15s; line-height:1.6; }
        .mcp-chip:hover { border-color:var(--mcp-acento); color:var(--mcp-acento); }
        .mcp-chip.activo { background:var(--mcp-acento); border-color:var(--mcp-acento); color:#fff; }

        .mcp-segmento { display:flex; flex-wrap:wrap; gap:8px; }
        .mcp-segmento label { margin:0; cursor:pointer; }
        .mcp-segmento input { position:absolute; opacity:0; pointer-events:none; }
        .mcp-segmento span { display:inline-block; padding:8px 14px; border:1px solid #d1d5db; border-radius:10px; font-size:14px;
                             font-weight:500; color:#374151; transition:all .15s; }
        .mcp-segmento input:checked + span { background:var(--mcp-acento-suave); border-color:var(--mcp-acento); color:var(--mcp-acento); font-weight:600; }
        .mcp-segmento input:focus-visible + span { box-shadow:0 0 0 3px rgba(79,70,229,.2); }

        .mcp-switch { display:inline-flex; align-items:center; gap:8px; font-size:12.5px; font-weight:400; color:var(--mcp-tenue); cursor:pointer; margin:0; }
        .mcp-switch input { accent-color:var(--mcp-acento); margin:0; }

        .mcp-reparto { display:flex; flex-direction:column; gap:12px; }
        .mcp-persona { display:grid; grid-template-columns:minmax(0,1.3fr) minmax(0,2fr) 92px 110px; gap:14px; align-items:center;
                       padding:10px 12px; border:1px solid var(--mcp-borde); border-radius:12px; }
        @media (max-width: 600px) { .mcp-persona { grid-template-columns:1fr 92px; } .mcp-persona .mcp-rango { grid-column:1 / -1; order:3; } }
        .mcp-persona-nombre { display:flex; align-items:center; gap:10px; font-weight:600; font-size:14px; min-width:0; }
        .mcp-persona-nombre span:last-child { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .mcp-avatar { flex:none; width:30px; height:30px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center;
                      font-size:12px; font-weight:700; color:#fff; }
        .mcp-rango input[type=range] { width:100%; accent-color:var(--mcp-acento); }
        .mcp-pct { position:relative; }
        .mcp-pct .mcp-input { height:36px; padding-right:24px; text-align:right; }
        .mcp-pct span { position:absolute; right:10px; top:50%; transform:translateY(-50%); color:var(--mcp-tenue); font-size:13px; }
        .mcp-monto { text-align:right; font-variant-numeric:tabular-nums; font-weight:600; font-size:14px; }
        .mcp-monto small { display:block; font-weight:400; color:var(--mcp-tenue); font-size:11.5px; }

        .mcp-medidor { height:8px; border-radius:999px; background:#f1f5f9; overflow:hidden; margin:16px 0 8px; display:flex; }
        .mcp-medidor div { height:100%; transition:width .25s; }
        .mcp-estado-suma { font-size:13px; display:flex; gap:6px; align-items:center; }

        .mcp-resumen { background:#0f172a; color:#e2e8f0; border-radius:16px; padding:22px; margin-bottom:16px; }
        .mcp-resumen h3 { color:#94a3b8; font-size:12px; text-transform:uppercase; letter-spacing:.06em; font-weight:600; }
        .mcp-cuota { font-size:34px; font-weight:800; color:#fff; line-height:1.1; margin:6px 0 2px; font-variant-numeric:tabular-nums; }
        .mcp-resumen dl { margin:18px 0 0; display:grid; grid-template-columns:auto 1fr; gap:9px 14px; font-size:13.5px; }
        .mcp-resumen dt { color:#94a3b8; font-weight:400; }
        .mcp-resumen dd { margin:0; text-align:right; color:#fff; font-weight:600; font-variant-numeric:tabular-nums; }
        .mcp-meses { display:flex; flex-wrap:wrap; gap:5px; margin-top:16px; padding-top:16px; border-top:1px solid #1e293b; }
        .mcp-mes { font-size:11.5px; padding:3px 8px; border-radius:6px; background:#1e293b; color:#cbd5e1; }
        .mcp-mes.mas { background:transparent; color:#94a3b8; }

        .mcp-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; width:100%; height:46px; border-radius:12px;
                   font-size:15px; font-weight:600; border:1px solid transparent; cursor:pointer; transition:all .15s; }
        .mcp-btn--primario { background:var(--mcp-acento); color:#fff; box-shadow:0 4px 14px rgba(79,70,229,.35); }
        .mcp-btn--primario:hover { background:#4338ca; }
        .mcp-btn--primario[disabled] { opacity:.7; cursor:wait; }
        .mcp-btn--secundario { background:#fff; color:#374151; border-color:#d1d5db; height:40px; font-size:14px; margin-top:10px; }
        .mcp-btn--secundario:hover { border-color:var(--mcp-acento); color:var(--mcp-acento); }
        .mcp-atajo { text-align:center; color:var(--mcp-tenue); font-size:12px; margin-top:10px; }
        .mcp-atajo kbd { background:#f1f5f9; color:#334155; border:1px solid #cbd5e1; border-radius:4px; padding:1px 5px; font-size:11px; box-shadow:none; }
        .mcp-alerta-errores { background:#fef2f2; border:1px solid #fecaca; color:#991b1b; border-radius:12px; padding:12px 14px; font-size:13.5px; margin-bottom:14px; }
        .mcp-link { background:none; border:0; padding:0; color:var(--mcp-acento); font-size:13px; font-weight:600; cursor:pointer; }
        .mcp-link:hover { text-decoration:underline; }
        [x-cloak] { display:none !important; }
    </style>

    {{-- Encabezado --}}
    <div class="mcp-top">
        <div>
            <a href="{{ url('movimientos') }}" class="mcp-volver"><i class="fa fa-arrow-left"></i> Movimientos</a>
            @if($modo === 'crear')
                <h1>Nuevo gasto</h1>
                <p class="mcp-sub" style="margin-bottom:0">Las cuotas se generan solas según el plazo.</p>
            @else
                <h1>Copiar movimiento</h1>
                <p class="mcp-sub" style="margin-bottom:0">
                    Basado en <strong>{{ ucwords($original['descripcion']) }}</strong>.
                    Revisa los datos y crea el nuevo gasto.
                </p>
            @endif
        </div>
        @if($modo !== 'crear')
            <span class="mcp-badge mcp-badge--editado" wire:dirty><i class="fa fa-pencil"></i> Cambios respecto al original</span>
        @endif
    </div>

    {{-- Con Livewire activo, wire:submit evita el envío normal. Sin JavaScript, el
         formulario se envía a movimientos/copiarStore como antes. --}}
    <form wire:submit="guardar" method="POST" action="{{ url($modo === 'crear' ? 'movimientos/store' : 'movimientos/copiarStore') }}" novalidate>
    @csrf
    <div class="mcp-grid">

        {{-- Columna principal --}}
        <div>

            {{-- 1. Datos del gasto --}}
            <div class="mcp-card">
                <h2><i class="fa fa-file-text-o"></i> Datos del gasto</h2>
                <div class="mcp-filas">

                    <div class="mcp-campo mcp-ancho">
                        <label for="mcp-descripcion">
                            Descripción
                            <small x-text="($wire.descripcion || '').length + ' / 70'"></small>
                        </label>
                        <input id="mcp-descripcion" type="text" maxlength="70" autocomplete="off"
                               class="mcp-input @error('descripcion') is-error @enderror" name="descripcion" wire:model="descripcion" value="{{ $descripcion }}">
                        @error('descripcion') <div class="mcp-error"><i class="fa fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                    </div>

                    <div class="mcp-campo">
                        <label for="mcp-total">Monto total</label>
                        <div class="mcp-prefijo">
                            <span>$</span>
                            <input id="mcp-total" type="number" min="0" step="any" inputmode="decimal"
                                   class="mcp-input @error('total') is-error @enderror" name="total" wire:model="total" value="{{ $total }}">
                        </div>
                        @error('total') <div class="mcp-error"><i class="fa fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                        <div class="mcp-ayuda" x-show="original.total > 0 && Number($wire.total) !== original.total" x-cloak>
                            Original: <span x-text="clp(original.total)"></span>
                        </div>
                    </div>

                    <div class="mcp-campo">
                        <label for="mcp-fecha">Fecha del gasto</label>
                        <input id="mcp-fecha" type="date" class="mcp-input @error('fecha') is-error @enderror" name="fecha" wire:model="fecha" value="{{ $fecha }}">
                        @error('fecha') <div class="mcp-error"><i class="fa fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                        <div class="mcp-chips">
                            <button type="button" class="mcp-chip" :class="{ activo: $wire.fecha === hoy() }" @click="$wire.fecha = hoy()">Hoy</button>
                            <button type="button" class="mcp-chip" :class="{ activo: $wire.fecha === ayer() }" @click="$wire.fecha = ayer()">Ayer</button>
                        </div>
                    </div>

                    <div class="mcp-campo mcp-ancho">
                        <span class="mcp-etiqueta">Estado</span>
                        <div class="mcp-segmento" role="radiogroup">
                            @foreach($cat['estados'] as $estado)
                                <label wire:key="estado-{{ $estado->id }}">
                                    <input type="radio" name="estado_id" value="{{ $estado->id }}" wire:model="estado_id" @checked((string) $estado_id === (string) $estado->id)>
                                    <span>{{ ucwords($estado->descripcion) }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('estado_id') <div class="mcp-error"><i class="fa fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            {{-- 2. Cuotas y períodos --}}
            <div class="mcp-card">
                <h2><i class="fa fa-calendar"></i> Cuotas y períodos</h2>
                <div class="mcp-filas">

                    <div class="mcp-campo">
                        <label for="mcp-plazo">Plazo <small>meses · 0 = indefinido</small></label>
                        <input id="mcp-plazo" type="number" min="0" max="120" step="1" inputmode="numeric"
                               class="mcp-input @error('plazo') is-error @enderror" name="plazo" wire:model="plazo" value="{{ $plazo }}">
                        @error('plazo') <div class="mcp-error"><i class="fa fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                        <div class="mcp-chips">
                            <template x-for="p in [1, 3, 6, 12, 24]" :key="p">
                                <button type="button" class="mcp-chip" :class="{ activo: Number($wire.plazo) === p }"
                                        @click="$wire.plazo = String(p)" x-text="p === 1 ? 'Contado' : p + ' cuotas'"></button>
                            </template>
                            <button type="button" class="mcp-chip" :class="{ activo: $wire.plazo !== '' && Number($wire.plazo) === 0 }"
                                    @click="$wire.plazo = '0'">Indefinido</button>
                        </div>
                    </div>

                    <div class="mcp-campo">
                        <label for="mcp-dia">Día de vencimiento <small>1 al 31</small></label>
                        <input id="mcp-dia" type="number" min="1" max="31" step="1" inputmode="numeric"
                               class="mcp-input @error('dia_vence') is-error @enderror" name="dia_vence" wire:model="dia_vence" value="{{ $dia_vence }}">
                        @error('dia_vence') <div class="mcp-error"><i class="fa fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                    </div>

                    <div class="mcp-campo">
                        <label for="mcp-inicio">Primera cuota</label>
                        <input id="mcp-inicio" type="month" placeholder="AAAA-MM"
                               class="mcp-input @error('periodo_inicio') is-error @enderror" name="periodo_inicio" wire:model="periodo_inicio" value="{{ $periodo_inicio }}">
                        @error('periodo_inicio') <div class="mcp-error"><i class="fa fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                        <div class="mcp-chips">
                            <button type="button" class="mcp-chip" :class="{ activo: $wire.periodo_inicio === mesDesdeHoy(0) }" @click="$wire.periodo_inicio = mesDesdeHoy(0)">Este mes</button>
                            <button type="button" class="mcp-chip" :class="{ activo: $wire.periodo_inicio === mesDesdeHoy(1) }" @click="$wire.periodo_inicio = mesDesdeHoy(1)">Próximo mes</button>
                        </div>
                    </div>

                    <div class="mcp-campo">
                        <label for="mcp-termino">
                            Última cuota
                            <span class="mcp-switch">
                                <input type="checkbox" x-model="terminoAuto"> automática
                            </span>
                        </label>
                        <input id="mcp-termino" type="month" placeholder="AAAA-MM" :readonly="terminoAuto"
                               :style="terminoAuto ? 'background:#f8fafc;color:#6b7280' : ''"
                               class="mcp-input @error('periodo_termino') is-error @enderror" name="periodo_termino" wire:model="periodo_termino" value="{{ $periodo_termino }}">
                        @error('periodo_termino') <div class="mcp-error"><i class="fa fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                        <div class="mcp-ayuda" x-show="esIndefinido()" x-cloak>
                            Plazo indefinido: se generan {{ \App\Actions\CrearMovimiento::CUOTAS_INDEFINIDO }} cuotas.
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. Clasificación --}}
            <div class="mcp-card">
                <h2><i class="fa fa-tags"></i> Clasificación</h2>
                <div class="mcp-filas">
                    {{-- Tipo (padre) → categoría (hija): al cambiar el tipo se recargan las categorías. --}}
                    <div class="mcp-campo" wire:key="sel-tipo_gasto_id">
                        <label for="mcp-tipo_gasto_id">Tipo de gasto</label>
                        <select id="mcp-tipo_gasto_id" name="tipo_gasto_id" class="mcp-input @error('tipo_gasto_id') is-error @enderror" wire:model.live="tipo_gasto_id">
                            <option value="">Elegir…</option>
                            @foreach($cat['tipoGastos'] as $op)
                                <option value="{{ $op->id }}" @selected((string) $tipo_gasto_id === (string) $op->id)>{{ ucwords($op->descripcion) }}</option>
                            @endforeach
                        </select>
                        @error('tipo_gasto_id') <div class="mcp-error"><i class="fa fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                    </div>
                    <div class="mcp-campo" wire:key="sel-categoria_gasto_id">
                        <label for="mcp-categoria_gasto_id">Categoría</label>
                        @php $grupos = $this->gruposCategoria; $propias = count($grupos[''] ?? []); @endphp
                        <select id="mcp-categoria_gasto_id" name="categoria_gasto_id" class="mcp-input @error('categoria_gasto_id') is-error @enderror"
                                wire:model.live="categoria_gasto_id" wire:loading.attr="disabled" wire:target="tipo_gasto_id">
                            <option value="">{{ $tipo_gasto_id === '' ? 'Elegir… (o elige primero el tipo)' : 'Elegir…' }}</option>
                            @include('admin.partials.opciones-categoria', ['grupos' => $grupos, 'seleccionada' => $categoria_gasto_id])
                        </select>
                        @if($errors->has('categoria_gasto_id'))
                            <div class="mcp-error"><i class="fa fa-exclamation-circle"></i> {{ $errors->first('categoria_gasto_id') }}</div>
                        @elseif($tipo_gasto_id !== '' && $propias === 0)
                            <div class="mcp-ayuda">Este tipo aún no tiene categorías. <a href="{{ url('categoriagastos/create?tipo=' . (int) $tipo_gasto_id) }}" target="_blank" rel="noopener">Crear una</a></div>
                        @endif
                    </div>
                    @foreach([
                        ['proveedor_id', 'Proveedor', $cat['proveedores']],
                        ['medio_pago_id', 'Medio de pago', $cat['medioPagos']],
                    ] as [$campo, $titulo, $opciones])
                        <div class="mcp-campo" wire:key="sel-{{ $campo }}">
                            <label for="mcp-{{ $campo }}">{{ $titulo }}</label>
                            <select id="mcp-{{ $campo }}" name="{{ $campo }}" class="mcp-input @error($campo) is-error @enderror" wire:model="{{ $campo }}">
                                <option value="">Elegir…</option>
                                @foreach($opciones as $op)
                                    <option value="{{ $op->id }}" @selected((string) $this->{$campo} === (string) $op->id)>{{ ucwords($op->descripcion) }}</option>
                                @endforeach
                            </select>
                            @error($campo) <div class="mcp-error"><i class="fa fa-exclamation-circle"></i> {{ $message }}</div> @enderror
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 4. Reparto --}}
            <div class="mcp-card">
                <h2 style="justify-content:space-between">
                    <span style="display:flex;align-items:center;gap:10px"><i class="fa fa-users"></i> Reparto del gasto</span>
                    <span class="mcp-chips" style="margin:0">
                        <button type="button" class="mcp-chip" @click="repartir([1])">Todo para mí</button>
                        <button type="button" class="mcp-chip" x-show="visibles.length > 1" @click="repartir(visibles)">Partes iguales</button>
                    </span>
                </h2>

                <div class="mcp-reparto">
                    @foreach($participantes as $u => $nombre)
                        <div class="mcp-persona" wire:key="persona-{{ $u }}" x-show="visibles.includes({{ $u }})" x-transition.opacity>
                            <div class="mcp-persona-nombre">
                                <span class="mcp-avatar" style="background: {{ ['#4f46e5','#0891b2','#db2777','#ea580c','#16a34a'][$u - 1] }}">
                                    {{ mb_strtoupper(mb_substr($nombre, 0, 1)) }}
                                </span>
                                <span title="{{ $nombre }}">{{ $nombre }}</span>
                            </div>
                            <div class="mcp-rango">
                                <input type="range" min="0" max="100" step="1" aria-label="Porcentaje de {{ $nombre }}"
                                       :value="pct({{ $u }})" @input="ajustar({{ $u }}, $event.target.value)"
                                       value="{{ (float) $this->{'user'.$u.'_porcentaje'} }}">
                            </div>
                            <div class="mcp-pct">
                                <input type="number" min="0" step="any" inputmode="decimal" aria-label="% {{ $nombre }}" name="user{{ $u }}_porcentaje"
                                       class="mcp-input @error('user'.$u.'_porcentaje') is-error @enderror"
                                       max="100" wire:model="user{{ $u }}_porcentaje" @input="ajustar({{ $u }}, $event.target.value)"
                                       value="{{ $this->{'user'.$u.'_porcentaje'} }}">
                                <span>%</span>
                            </div>
                            <div class="mcp-monto">
                                <span x-text="clp(montoUsuario({{ $u }}))"></span>
                                <small>por cuota</small>
                            </div>
                        </div>
                        @error('user'.$u.'_porcentaje') <div class="mcp-error"><i class="fa fa-exclamation-circle"></i> {{ $nombre }}: {{ $message }}</div> @enderror
                    @endforeach
                </div>

                <div class="mcp-medidor" aria-hidden="true">
                    <template x-for="u in visibles" :key="u">
                        <div :style="`width:${Math.min(pct(u), 100)}%; background:${colores[u - 1]}`"></div>
                    </template>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
                    <div class="mcp-estado-suma" :style="`color:${sumaTotal() > 100 ? 'var(--mcp-error)' : (sumaTotal() === 100 ? 'var(--mcp-ok)' : 'var(--mcp-alerta)')}`">
                        <i class="fa" :class="sumaTotal() > 100 ? 'fa-exclamation-circle' : (sumaTotal() === 100 ? 'fa-check-circle' : 'fa-info-circle')"></i>
                        <span x-text="sumaTotal() > 100
                            ? 'El reparto suma ' + sumaTotal().toLocaleString('es-CL') + '%: no puede superar el 100%'
                            : (sumaTotal() === 100 ? 'El reparto suma 100%' : 'El reparto suma ' + sumaTotal().toLocaleString('es-CL') + '% (no es obligatorio que sume 100%)')"></span>
                        <button type="button" class="mcp-link" x-show="sumaTotal() > 100" x-cloak @click="ajustarA100()" style="margin-left:6px">Ajustar a 100%</button>
                    </div>
                    <button type="button" class="mcp-link" x-show="visibles.length < 5" @click="agregarParticipante()">
                        <i class="fa fa-plus"></i> Agregar participante
                    </button>
                </div>
            </div>
        </div>

        {{-- Columna lateral: resumen --}}
        <aside class="mcp-lateral">
            <div class="mcp-resumen" aria-live="polite">
                <h3>Cuota mensual</h3>
                <div class="mcp-cuota" x-text="clp(cuota())"></div>
                <div style="color:#94a3b8;font-size:13px" x-text="textoCuotas()"></div>

                <dl>
                    <dt>Total</dt>
                    <dd x-text="clp(Number($wire.total) || 0)"></dd>
                    <dt>Tu parte por cuota</dt>
                    <dd x-text="clp(montoUsuario(1))"></dd>
                    <dt>Período</dt>
                    <dd x-text="rangoPeriodos()"></dd>
                    <dt>Vencimiento</dt>
                    <dd x-text="$wire.dia_vence ? 'Día ' + $wire.dia_vence + ' de cada mes' : '—'"></dd>
                </dl>

                <div class="mcp-meses" x-show="meses().length" x-cloak>
                    <template x-for="m in meses().slice(0, 12)" :key="m">
                        <span class="mcp-mes" x-text="m"></span>
                    </template>
                    <span class="mcp-mes mas" x-show="meses().length > 12" x-text="'+' + (meses().length - 12) + ' más'"></span>
                </div>
            </div>

            @if($errors->any())
                <div class="mcp-alerta-errores" role="alert">
                    <i class="fa fa-exclamation-triangle"></i>
                    Revisa {{ $errors->count() === 1 ? 'el campo marcado' : 'los ' . $errors->count() . ' campos marcados' }} antes de guardar.
                </div>
            @endif

            <button type="submit" class="mcp-btn mcp-btn--primario" wire:loading.attr="disabled" wire:target="guardar">
                <span wire:loading.remove wire:target="guardar">@if($modo === 'crear')<i class="fa fa-check"></i> Crear gasto @else<i class="fa fa-clone"></i> Crear copia @endif</span>
                <span wire:loading wire:target="guardar"><i class="fa fa-spinner fa-spin"></i> Guardando…</span>
            </button>
            <button type="button" class="mcp-btn mcp-btn--secundario" wire:click="restablecer" wire:loading.attr="disabled"
                    wire:confirm="{{ $modo === 'crear' ? '¿Limpiar el formulario?' : '¿Volver a los valores del movimiento original?' }}">
                <i class="fa fa-undo"></i> {{ $modo === 'crear' ? 'Limpiar formulario' : 'Restablecer valores originales' }}
            </button>
            <div class="mcp-atajo"><kbd>Ctrl</kbd> + <kbd>Enter</kbd> para guardar</div>
        </aside>
    </div>
    </form>
</div>
