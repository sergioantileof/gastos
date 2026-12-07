@section('titulo', 'Cuotas del gasto')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $nombres = \App\Support\Participantes::nombres(auth()->user());
    $meses = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    $clp = fn ($n) => '$' . number_format((float) $n, 0, ',', '.');
    $pct = fn ($n) => $n === null || $n === '' ? '' : rtrim(rtrim(number_format((float) $n, 2, ',', '.'), '0'), ',') . '%';
    $conMontos = collect([2, 3, 4, 5])->filter(fn ($u) => $datoDetalles->sum("user{$u}_monto") > 0)->values();
    $todas = request()->boolean('todas');
    $confirmado = $datoDetalles->where('estado_id', 4)->sum('total');
    $total = $datoDetalles->sum('total');
@endphp
<div class="container">
    <x-ui.pagina :titulo="ucwords($datos->descripcion)" :subtitulo="ucwords($datos->categoria_gasto_descripcion ?? '') . ' · ' . ucwords($datos->medio_pago_descripcion ?? '')"
                 :volver="url('movimientos')" volver-texto="Movimientos">
        <x-slot:acciones>
            <a href="{{ url('movimientos/edit/' . $datos->id) }}" class="ui-btn"><i class="fa fa-pencil"></i> Editar gasto</a>
            <a href="{{ url('movimientodetalles/agregar/' . $datos->id) }}" class="ui-btn ui-btn--primario"><i class="fa fa-plus"></i> Agregar cuotas</a>
        </x-slot:acciones>

        <div class="ui-kpis">
            <div class="ui-kpi ui-kpi--oscuro"><span>{{ $todas ? 'Todas las cuotas' : 'Cuotas pendientes' }}</span><strong>{{ $clp($total) }}</strong><small>{{ $datoDetalles->count() }} cuotas</small></div>
            <div class="ui-kpi"><span>Tu parte</span><strong>{{ $clp($datoDetalles->sum('user1_monto')) }}</strong></div>
            <div class="ui-kpi"><span>Confirmado</span><strong>{{ $clp($confirmado) }}</strong>
                <div class="ui-barra"><div style="width: {{ $total > 0 ? round($confirmado / $total * 100) : 0 }}%"></div></div></div>
            <div class="ui-kpi"><span>Total del gasto</span><strong>{{ $clp($datos->total) }}</strong><small>{{ (int) $datos->plazo === 0 ? 'Recurrente' : $datos->plazo . ' cuotas' }}</small></div>
        </div>

        <form action="{{ url('movimientodetalles/modificar') }}" method="POST"
              x-data="{ marcadas: [], todas() { const c = [...$root.querySelectorAll('input[name=\'IdDetMov[]\']')].filter(i => !i.closest('tr').classList.contains('ui-oculta')); const marcar = this.marcadas.length < c.length; this.marcadas = marcar ? c.map(i => i.value) : []; } }">
            @csrf
            <input type="hidden" name="movimiento_id" value="{{ $datos->id }}">
            <input type="hidden" name="descripcion" value="{{ $datos->descripcion }}">

            <x-ui.panel>
                @if($datoDetalles->isEmpty())
                    <x-ui.vacio icono="fa-calendar-o" titulo="No hay cuotas {{ $todas ? '' : 'pendientes' }}">
                        @unless($todas)<a href="{{ url('movimientodetalles/show/' . $datos->id) }}?todas=1" class="ui-link">Ver también las pasadas</a> ·@endunless
                        <a href="{{ url('movimientodetalles/agregar/' . $datos->id) }}" class="ui-link">Agregar cuotas</a>
                    </x-ui.vacio>
                @else
                    <x-ui.tabla buscar="Buscar por mes, monto o estado…">
                        <x-slot:filtros>
                            <div class="ui-tabs">
                                <a href="{{ url('movimientodetalles/show/' . $datos->id) }}" class="{{ $todas ? '' : 'activo' }}">Desde este mes</a>
                                <a href="{{ url('movimientodetalles/show/' . $datos->id) }}?todas=1" class="{{ $todas ? 'activo' : '' }}">Todas</a>
                            </div>
                        </x-slot:filtros>
                        <table class="ui-tabla ui-tabla--tarjetas">
                            <thead>
                            <tr>
                                <th style="width:40px"><input type="checkbox" aria-label="Seleccionar todas" @click="todas()" :checked="marcadas.length && marcadas.length === {{ $datoDetalles->count() }}"></th>
                                <th data-ordenar="numero">Mes</th>
                                <th data-ordenar="numero" class="num">Monto</th>
                                <th data-ordenar="numero" class="num">{{ $nombres[1] }}</th>
                                @foreach($conMontos as $u)
                                    <th data-ordenar="numero" class="num">{{ $nombres[$u] }}</th>
                                @endforeach
                                <th data-ordenar>Estado</th>
                                <th class="fin"><span class="sr-only">Acciones</span></th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($datoDetalles as $c)
                                @php $f = \Illuminate\Support\Carbon::parse($c->periodo); @endphp
                                <tr class="{{ $f->isSameMonth(now()) ? 'destacada' : ($f->lt(now()->startOfMonth()) ? 'atenuada' : '') }}">
                                    <td><input type="checkbox" name="IdDetMov[]" value="{{ $c->id }}" x-model="marcadas" aria-label="Seleccionar {{ $meses[$f->month - 1] }} {{ $f->year }}"></td>
                                    <td data-label="Mes" data-valor="{{ $f->format('Ym') }}">
                                        <a href="{{ url('movimientodetalles/mes/' . $f->toDateString() . '/0') }}" class="ui-principal">{{ ucfirst($meses[$f->month - 1]) }} {{ $f->year }}</a>
                                        @if($c->observacion)<span class="ui-meta"><i class="fa fa-sticky-note-o"></i> {{ $c->observacion }}</span>@endif
                                    </td>
                                    <td data-label="Monto" class="num" data-valor="{{ (float) $c->total }}"><strong>{{ $clp($c->total) }}</strong></td>
                                    <td data-label="{{ $nombres[1] }}" class="num" data-valor="{{ (float) $c->user1_monto }}">{{ $clp($c->user1_monto) }}<span class="ui-meta">{{ $pct($c->user1_porcentaje) }}</span></td>
                                    @foreach($conMontos as $u)
                                        <td data-label="{{ $nombres[$u] }}" class="num" data-valor="{{ (float) $c->{"user{$u}_monto"} }}">{{ $clp($c->{"user{$u}_monto"}) }}<span class="ui-meta">{{ $pct($c->{"user{$u}_porcentaje"}) }}</span></td>
                                    @endforeach
                                    <td data-label="Estado"><x-ui.estado :id="$c->estado_id" /></td>
                                    <td class="fin">
                                        <div class="ui-iconos">
                                            <a href="{{ url('movimientodetalles/edit/' . $c->movimiento_id . '/' . $c->id . '/0') }}" class="ui-icono" title="Editar cuota"><i class="fa fa-pencil"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </x-ui.tabla>
                    <x-slot:pie>
                        <span class="ui-conteo"><span x-text="marcadas.length">0</span> seleccionadas</span>
                        <button type="submit" class="ui-btn ui-btn--primario" :disabled="!marcadas.length"><i class="fa fa-pencil-square-o"></i> Modificar seleccionadas</button>
                    </x-slot:pie>
                @endif
            </x-ui.panel>
        </form>
    </x-ui.pagina>
</div>
@endsection
