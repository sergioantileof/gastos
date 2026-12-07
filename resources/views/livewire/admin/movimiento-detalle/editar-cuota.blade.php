@php
    $participantes = $this->participantes;
    $visiblesIniciales = collect($participantes)->keys()->filter(
        fn ($u) => $u === 1 || ! str_starts_with($participantes[$u], 'Participante') || $this->{"user{$u}_porcentaje"} !== ''
    )->values();
    $meses = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    $fechaCuota = \Illuminate\Support\Carbon::parse($info['periodo']);
    $nombreMes = ucfirst($meses[$fechaCuota->month - 1]) . ' ' . $fechaCuota->year;
    $clp = fn ($n) => '$' . number_format((float) $n, 0, ',', '.');
    $coloresEstado = [1 => '#059669', 3 => '#d97706', 4 => '#2563eb'];
    $urlCuota = fn ($id) => url('movimientodetalles/edit/' . $movimientoId . '/' . $id . '/' . $estadoVolver);
@endphp

<div class="mec" x-data="editarCuota(@js($visiblesIniciales), @js(['total' => $info['total_original'], 'sugerida' => $info['cuota_sugerida']]))"
     @keydown.window.ctrl.enter.prevent="$wire.guardar()" @keydown.window.meta.enter.prevent="$wire.guardar()">
    <style>
        .mec { --acento:#4f46e5; --acento-suave:#eef2ff; --borde:#e5e7eb; --texto:#111827; --tenue:#6b7280;
               --ok:#059669; --alerta:#d97706; --error:#dc2626; color:var(--texto); font-size:15px; padding:32px 0 56px; }
        .mec *, .mec *::before, .mec *::after { box-sizing:border-box; }
        .mec h1, .mec h2, .mec h3 { margin:0; color:var(--texto); text-transform:none; letter-spacing:normal; }
        .mec a:hover { text-decoration:none; }

        .mec-top { display:flex; flex-wrap:wrap; justify-content:space-between; align-items:flex-end; gap:16px; margin-bottom:24px; }
        .mec-volver { display:inline-flex; align-items:center; gap:6px; color:var(--tenue); font-size:14px; margin-bottom:8px; }
        .mec-volver:hover { color:var(--acento); }
        .mec h1 { font-size:28px; font-weight:700; line-height:1.2; }
        .mec-sub { color:var(--tenue); margin:6px 0 0; display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
        .mec-chip { display:inline-flex; align-items:center; gap:6px; padding:3px 10px; border-radius:999px; font-size:12.5px; font-weight:600; background:var(--acento-suave); color:var(--acento); }
        .mec-badge { display:inline-flex; align-items:center; gap:6px; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:600; background:#fef3c7; color:#92400e; }
        .mec-nav { display:flex; gap:8px; }
        .mec-nav a, .mec-nav span { display:inline-flex; align-items:center; gap:6px; height:38px; padding:0 13px; border-radius:10px; border:1px solid var(--borde);
                                    background:#fff; color:#374151; font-size:13.5px; font-weight:600; }
        .mec-nav a:hover { border-color:var(--acento); color:var(--acento); }
        .mec-nav span { color:#cbd5e1; }

        .mec-grid { display:grid; grid-template-columns:minmax(0,1fr); gap:24px; align-items:start; }
        @media (min-width: 992px) { .mec-grid { grid-template-columns:minmax(0,1fr) 340px; } .mec-lateral { position:sticky; top:88px; } }
        .mec-card { background:#fff; border:1px solid var(--borde); border-radius:14px; padding:22px 22px 24px; box-shadow:0 1px 2px rgba(16,24,40,.04); margin-bottom:20px; }
        .mec-card h2 { font-size:16px; font-weight:700; display:flex; align-items:center; gap:10px; margin-bottom:18px; }
        .mec-card h2 .fa { width:30px; height:30px; border-radius:8px; background:var(--acento-suave); color:var(--acento);
                           display:inline-flex; align-items:center; justify-content:center; font-size:14px; }

        .mec-filas { display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:16px 18px; }
        .mec-filas .ancho { grid-column:1 / -1; }
        @media (max-width: 600px) { .mec-filas { grid-template-columns:minmax(0,1fr); } }
        .mec-campo label, .mec-etiqueta { display:flex; justify-content:space-between; align-items:baseline; gap:8px; font-size:13px; font-weight:600; color:#374151; margin-bottom:6px; }
        .mec-campo label small { font-weight:400; color:var(--tenue); }
        .mec-input { width:100%; height:42px; padding:0 12px; border:1px solid #d1d5db; border-radius:10px; background:#fff; font-size:15px; color:var(--texto);
                     transition:border-color .15s, box-shadow .15s; box-shadow:none; }
        textarea.mec-input { height:auto; min-height:76px; padding:10px 12px; resize:vertical; line-height:1.45; }
        .mec-input:focus { outline:none; border-color:var(--acento); box-shadow:0 0 0 3px rgba(79,70,229,.15); }
        .mec-input.is-error { border-color:var(--error); }
        .mec-prefijo { position:relative; }
        .mec-prefijo > span { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--tenue); }
        .mec-prefijo > .mec-input { padding-left:26px; font-size:20px; font-weight:700; height:50px; }
        .mec-error { color:var(--error); font-size:12.5px; margin-top:5px; }
        .mec-ayuda { color:var(--tenue); font-size:12.5px; margin-top:6px; }
        .mec-chips { display:flex; flex-wrap:wrap; gap:6px; margin-top:8px; }
        .mec-chipbtn { border:1px solid var(--borde); background:#fff; color:#374151; border-radius:999px; padding:3px 11px; font-size:12.5px; cursor:pointer; line-height:1.6; }
        .mec-chipbtn:hover { border-color:var(--acento); color:var(--acento); }

        .mec-segmento { display:flex; flex-wrap:wrap; gap:8px; }
        .mec-segmento label { margin:0; cursor:pointer; }
        .mec-segmento input { position:absolute; opacity:0; pointer-events:none; }
        .mec-segmento span { display:inline-flex; align-items:center; gap:7px; padding:8px 14px; border:1px solid #d1d5db; border-radius:10px; font-size:14px; font-weight:500; color:#374151; transition:all .15s; }
        .mec-segmento span i { width:8px; height:8px; border-radius:50%; display:inline-block; }
        .mec-segmento input:checked + span { background:var(--acento-suave); border-color:var(--acento); color:var(--acento); font-weight:600; }
        .mec-segmento input:focus-visible + span { box-shadow:0 0 0 3px rgba(79,70,229,.2); }

        .mec-reparto { display:flex; flex-direction:column; gap:12px; }
        .mec-persona { display:grid; grid-template-columns:minmax(0,1.3fr) minmax(0,2fr) 92px 110px; gap:14px; align-items:center; padding:10px 12px; border:1px solid var(--borde); border-radius:12px; }
        @media (max-width: 600px) { .mec-persona { grid-template-columns:1fr 92px; } .mec-persona .rango { grid-column:1 / -1; order:3; } }
        .mec-persona-nombre { display:flex; align-items:center; gap:10px; font-weight:600; font-size:14px; min-width:0; }
        .mec-persona-nombre span:last-child { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
        .mec-avatar { flex:none; width:30px; height:30px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; color:#fff; }
        .mec-persona input[type=range] { width:100%; accent-color:var(--acento); }
        .mec-pct { position:relative; }
        .mec-pct .mec-input { height:36px; padding-right:24px; text-align:right; }
        .mec-pct span { position:absolute; right:10px; top:50%; transform:translateY(-50%); color:var(--tenue); font-size:13px; }
        .mec-monto { text-align:right; font-variant-numeric:tabular-nums; font-weight:600; font-size:14px; }
        .mec-medidor { height:8px; border-radius:999px; background:#f1f5f9; overflow:hidden; margin:16px 0 8px; display:flex; }
        .mec-medidor div { height:100%; transition:width .25s; }
        .mec-link { background:none; border:0; padding:0; color:var(--acento); font-size:13px; font-weight:600; cursor:pointer; }

        .mec-resumen { background:#0f172a; color:#e2e8f0; border-radius:16px; padding:22px; margin-bottom:16px; }
        .mec-resumen h3 { color:#94a3b8; font-size:12px; text-transform:uppercase; letter-spacing:.06em; font-weight:600; }
        .mec-grande { font-size:34px; font-weight:800; color:#fff; line-height:1.1; margin:6px 0 2px; font-variant-numeric:tabular-nums; }
        .mec-dif { font-size:13px; }
        .mec-resumen dl { margin:18px 0 0; display:grid; grid-template-columns:auto 1fr; gap:9px 14px; font-size:13.5px; }
        .mec-resumen dt { color:#94a3b8; font-weight:400; }
        .mec-resumen dd { margin:0; text-align:right; color:#fff; font-weight:600; font-variant-numeric:tabular-nums; }
        .mec-resumen hr { border:0; border-top:1px solid #1e293b; margin:16px 0 0; }

        .mec-check { display:flex; gap:10px; align-items:flex-start; padding:12px 14px; border:1px solid var(--borde); border-radius:12px; background:#fff; margin-bottom:14px; cursor:pointer; font-weight:400; }
        .mec-check input { margin-top:3px; accent-color:var(--acento); }
        .mec-check strong { display:block; font-size:14px; }
        .mec-check small { color:var(--tenue); font-size:12.5px; }
        .mec-check.activo { border-color:var(--acento); background:var(--acento-suave); }

        .mec-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; width:100%; height:46px; border-radius:12px; font-size:15px; font-weight:600;
                   border:1px solid transparent; cursor:pointer; transition:all .15s; }
        .mec-btn--primario { background:var(--acento); color:#fff; box-shadow:0 4px 14px rgba(79,70,229,.35); }
        .mec-btn--primario:hover { background:#4338ca; }
        .mec-btn--primario[disabled] { opacity:.7; cursor:wait; }
        .mec-btn--secundario { background:#fff; color:#374151; border-color:#d1d5db; height:40px; font-size:14px; margin-top:10px; }
        .mec-btn--secundario:hover { border-color:var(--acento); color:var(--acento); }
        .mec-atajo { text-align:center; color:var(--tenue); font-size:12px; margin-top:10px; }
        .mec-atajo kbd { background:#f1f5f9; color:#334155; border:1px solid #cbd5e1; border-radius:4px; padding:1px 5px; font-size:11px; box-shadow:none; }
        .mec-alerta { background:#fef2f2; border:1px solid #fecaca; color:#991b1b; border-radius:12px; padding:12px 14px; font-size:13.5px; margin-bottom:14px; }
        [x-cloak] { display:none !important; }
    </style>

    {{-- Encabezado --}}
    <div class="mec-top">
        <div>
            <a href="{{ url('movimientodetalles/mes/' . $info['periodo'] . '/' . $estadoVolver) }}" class="mec-volver"><i class="fa fa-arrow-left"></i> Cuotas de {{ strtolower($nombreMes) }}</a>
            <h1>{{ ucwords($info['descripcion']) }}</h1>
            <div class="mec-sub">
                <span class="mec-chip"><i class="fa fa-calendar"></i> {{ $nombreMes }}</span>
                @if($info['plazo'] === 0)
                    <span class="mec-chip">Recurrente</span>
                @elseif($info['numero'])
                    <span class="mec-chip">Cuota {{ $info['numero'] }} de {{ $info['cantidad'] }}</span>
                @endif
                <span class="mec-badge" wire:dirty><i class="fa fa-pencil"></i> Cambios sin guardar</span>
            </div>
        </div>
        <div class="mec-nav">
            @if($info['anterior'])
                <a href="{{ $urlCuota($info['anterior']) }}" title="Cuota anterior"><i class="fa fa-chevron-left"></i> Anterior</a>
            @else
                <span><i class="fa fa-chevron-left"></i> Anterior</span>
            @endif
            @if($info['proxima'])
                <a href="{{ $urlCuota($info['proxima']) }}" title="Cuota siguiente">Siguiente <i class="fa fa-chevron-right"></i></a>
            @else
                <span>Siguiente <i class="fa fa-chevron-right"></i></span>
            @endif
        </div>
    </div>

    {{-- Con Livewire activo, wire:submit evita el envío normal. Sin JavaScript,
         el formulario se envía a movimientodetalles/update como antes. --}}
    <form wire:submit="guardar" method="POST" action="{{ url('movimientodetalles/update') }}" novalidate>
    @csrf
    <input type="hidden" name="id" value="{{ $cuotaId }}">
    <input type="hidden" name="estado" value="{{ $estadoVolver }}">
    <input type="hidden" name="periodo" value="{{ $info['periodo'] }}">

    <div class="mec-grid">
        <div>
            {{-- Monto y estado --}}
            <div class="mec-card">
                <h2><i class="fa fa-money"></i> Monto y estado</h2>
                <div class="mec-filas">
                    <div class="mec-campo">
                        <label for="mec-total">Monto de la cuota</label>
                        <div class="mec-prefijo">
                            <span>$</span>
                            <input id="mec-total" type="number" min="0" step="any" inputmode="decimal" name="total"
                                   class="mec-input @error('total') is-error @enderror" wire:model="total" value="{{ $total }}">
                        </div>
                        @error('total') <div class="mec-error">{{ $message }}</div> @enderror
                        <div class="mec-chips">
                            <button type="button" class="mec-chipbtn" x-show="Number($wire.total) !== original.total" x-cloak
                                    @click="$wire.total = String(original.total)">Original: <span x-text="clp(original.total)"></span></button>
                            <button type="button" class="mec-chipbtn" x-show="original.sugerida !== original.total && Number($wire.total) !== original.sugerida" x-cloak
                                    @click="$wire.total = String(original.sugerida)">Cuota del gasto: <span x-text="clp(original.sugerida)"></span></button>
                        </div>
                    </div>

                    <div class="mec-campo">
                        <span class="mec-etiqueta">Estado</span>
                        <div class="mec-segmento" role="radiogroup">
                            @foreach($this->estados as $e)
                                <label wire:key="estado-{{ $e->id }}">
                                    <input type="radio" name="estado_id" value="{{ $e->id }}" wire:model="estado_id" @checked((string) $estado_id === (string) $e->id)>
                                    <span><i style="background: {{ $coloresEstado[$e->id] ?? '#94a3b8' }}"></i>{{ ucwords($e->descripcion) }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('estado_id') <div class="mec-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="mec-campo ancho">
                        <label for="mec-obs">Nota <small x-text="($wire.observacion || '').length + ' / 255'"></small></label>
                        <textarea id="mec-obs" name="observacion" maxlength="255" rows="2" placeholder="Ej.: pagado con transferencia, monto ajustado por reajuste…"
                                  class="mec-input @error('observacion') is-error @enderror" wire:model="observacion">{{ $observacion }}</textarea>
                        @error('observacion') <div class="mec-error">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>

            {{-- Reparto --}}
            <div class="mec-card">
                <h2 style="justify-content:space-between">
                    <span style="display:flex;align-items:center;gap:10px"><i class="fa fa-users"></i> Reparto de la cuota</span>
                    <span class="mec-chips" style="margin:0">
                        <button type="button" class="mec-chipbtn" @click="repartir([1])">Todo para mí</button>
                        <button type="button" class="mec-chipbtn" x-show="visibles.length > 1" @click="repartir(visibles)">Partes iguales</button>
                    </span>
                </h2>

                <div class="mec-reparto">
                    @foreach($participantes as $u => $nombre)
                        <div class="mec-persona" wire:key="persona-{{ $u }}" x-show="visibles.includes({{ $u }})">
                            <div class="mec-persona-nombre">
                                <span class="mec-avatar" style="background: {{ ['#4f46e5','#0891b2','#db2777','#ea580c','#16a34a'][$u - 1] }}">{{ mb_strtoupper(mb_substr($nombre, 0, 1)) }}</span>
                                <span title="{{ $nombre }}">{{ $nombre }}</span>
                            </div>
                            <div class="rango">
                                <input type="range" min="0" max="100" step="1" aria-label="Porcentaje de {{ $nombre }}"
                                       :value="pct({{ $u }})" @input="ajustar({{ $u }}, $event.target.value)"
                                       value="{{ (float) $this->{'user'.$u.'_porcentaje'} }}">
                            </div>
                            <div class="mec-pct">
                                <input type="number" min="0" step="any" inputmode="decimal" aria-label="% {{ $nombre }}" name="user{{ $u }}_porcentaje"
                                       class="mec-input @error('user'.$u.'_porcentaje') is-error @enderror"
                                       max="100" wire:model="user{{ $u }}_porcentaje" @input="ajustar({{ $u }}, $event.target.value)"
                                       value="{{ $this->{'user'.$u.'_porcentaje'} }}">
                                <span>%</span>
                            </div>
                            <div class="mec-monto" x-text="clp(montoUsuario({{ $u }}))"></div>
                        </div>
                        @error('user'.$u.'_porcentaje') <div class="mec-error">{{ $nombre }}: {{ $message }}</div> @enderror
                    @endforeach
                </div>

                <div class="mec-medidor" aria-hidden="true">
                    <template x-for="u in visibles" :key="u">
                        <div :style="`width:${Math.min(pct(u), 100)}%; background:${colores[u - 1]}`"></div>
                    </template>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;font-size:13px">
                    <span :style="`color:${sumaTotal() > 100 ? 'var(--error)' : (sumaTotal() === 100 ? 'var(--ok)' : 'var(--alerta)')}`">
                        <i class="fa" :class="sumaTotal() > 100 ? 'fa-exclamation-circle' : (sumaTotal() === 100 ? 'fa-check-circle' : 'fa-info-circle')"></i>
                        <span x-text="sumaTotal() > 100
                            ? 'El reparto suma ' + sumaTotal().toLocaleString('es-CL') + '%: no puede superar el 100%'
                            : (sumaTotal() === 100 ? 'El reparto suma 100%' : 'El reparto suma ' + sumaTotal().toLocaleString('es-CL') + '%')"></span>
                        <button type="button" class="mec-link" x-show="sumaTotal() > 100" x-cloak @click="ajustarA100()" style="margin-left:6px">Ajustar a 100%</button>
                    </span>
                    <button type="button" class="mec-link" x-show="visibles.length < 5" @click="agregarParticipante()"><i class="fa fa-plus"></i> Agregar participante</button>
                </div>
            </div>
        </div>

        {{-- Lateral --}}
        <aside class="mec-lateral">
            <div class="mec-resumen" aria-live="polite">
                <h3>Esta cuota</h3>
                <div class="mec-grande" x-text="clp(Number($wire.total) || 0)">{{ $clp($total) }}</div>
                <div class="mec-dif" x-show="Number($wire.total) !== original.total" x-cloak
                     :style="`color:${Number($wire.total) > original.total ? '#fca5a5' : '#6ee7b7'}`"
                     x-text="(Number($wire.total) > original.total ? '+' : '−') + clp(Math.abs(Number($wire.total) - original.total)) + ' respecto a lo guardado'"></div>
                <dl>
                    <dt>Tu parte</dt><dd x-text="clp(montoUsuario(1))"></dd>
                    <dt>Categoría</dt><dd>{{ ucwords($info['categoria'] ?? '—') }}</dd>
                    <dt>Medio de pago</dt><dd>{{ ucwords($info['medio_pago'] ?? '—') }}</dd>
                    <dt>Proveedor</dt><dd>{{ ucwords($info['proveedor'] ?? '—') }}</dd>
                    <dt>Total del gasto</dt><dd>{{ $clp($info['total_movimiento']) }}</dd>
                </dl>
                <hr>
                <a href="{{ url('movimientodetalles/show/' . $movimientoId) }}" style="display:inline-block;margin-top:12px;color:#c7d2fe;font-size:13px">
                    <i class="fa fa-list-ul"></i> Ver todas las cuotas del gasto
                </a>
            </div>

            @if($info['siguientes'] > 0)
                <label class="mec-check" :class="{ activo: $wire.aplicarSiguientes }">
                    <input type="checkbox" wire:model="aplicarSiguientes">
                    <span>
                        <strong>Aplicar a las {{ $info['siguientes'] }} {{ $info['siguientes'] === 1 ? 'cuota siguiente' : 'cuotas siguientes' }}</strong>
                        <small>Copia el monto y el reparto. El estado y la nota de cada una no cambian.</small>
                    </span>
                </label>
            @endif

            @if($errors->any())
                <div class="mec-alerta" role="alert"><i class="fa fa-exclamation-triangle"></i> Revisa los campos marcados.</div>
            @endif

            <button type="submit" class="mec-btn mec-btn--primario" wire:loading.attr="disabled" wire:target="guardar">
                <span wire:loading.remove wire:target="guardar"><i class="fa fa-check"></i> Guardar cuota</span>
                <span wire:loading wire:target="guardar"><i class="fa fa-spinner fa-spin"></i> Guardando…</span>
            </button>
            <button type="button" class="mec-btn mec-btn--secundario" wire:click="restablecer" wire:loading.attr="disabled">
                <i class="fa fa-undo"></i> Deshacer cambios
            </button>
            <div class="mec-atajo"><kbd>Ctrl</kbd> + <kbd>Enter</kbd> para guardar</div>
        </aside>
    </div>
    </form>
</div>
