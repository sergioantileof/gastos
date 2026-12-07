@section('titulo', 'Proyección de gastos')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $meses = ['ene','feb','mar','abr','may','jun','jul','ago','sep','oct','nov','dic'];
    $inicio = now()->startOfMonth();
    $columnas = collect(range(0, 12))->map(fn ($i) => $inicio->copy()->addMonthsNoOverflow($i));
    $filas = collect($datos)->filter(fn ($d) => collect(range(0, 12))->sum(fn ($i) => (float) $d->{"mes$i"}) > 0)->values();
    $totales = $columnas->keys()->map(fn ($i) => $filas->sum(fn ($d) => (float) $d->{"mes$i"}));
    $maximo = max(1, $filas->flatMap(fn ($d) => collect(range(0, 12))->map(fn ($i) => (float) $d->{"mes$i"}))->max() ?? 1);
    $miles = fn ($n) => $n ? number_format((float) $n / 1000, (float) $n < 10000 ? 1 : 0, ',', '.') . 'k' : '';
    $clp = fn ($n) => '$' . number_format((float) $n, 0, ',', '.');
    $tabs = ['categ' => 'Categoría', 'medpag' => 'Medio de pago', 'tipgas' => 'Tipo de gasto'];
@endphp
<div class="container">
    <x-ui.pagina titulo="Proyección de gastos" subtitulo="Cuotas de los próximos 13 meses por {{ strtolower($titulo) }}." :volver="url('movimientos/periodos')" volver-texto="Períodos">
        <x-slot:acciones>
            <div class="ui-tabs" role="tablist">
                @foreach($tabs as $clave => $texto)
                    <a href="{{ url('movimientos/proyeccion/' . $clave) }}" class="{{ $tipo === $clave ? 'activo' : '' }}" role="tab">{{ $texto }}</a>
                @endforeach
            </div>
        </x-slot:acciones>
        <style>
            .pry td.celda { text-align:right; font-variant-numeric:tabular-nums; padding:0; }
            .pry td.celda a { display:block; padding:12px 10px; color:#1e1b4b; font-size:13px; font-weight:600; }
            .pry td.celda a:hover { outline:2px solid var(--acento); outline-offset:-2px; border-radius:6px; }
            .pry th.mes { text-align:right; }
            .pry th.mes.actual, .pry td.actual { box-shadow:inset 0 -2px 0 var(--acento); }
            .pry td.nombre { position:sticky; left:0; background:#fff; z-index:1; min-width:180px; font-weight:600; }
            .pry th.nombre { position:sticky; left:0; z-index:2; }
        </style>
        <x-ui.panel>
            @if($filas->isEmpty())
                <x-ui.vacio icono="fa-line-chart" titulo="No hay cuotas en los próximos meses"></x-ui.vacio>
            @else
                <x-ui.tabla buscar="Filtrar {{ strtolower($titulo) }}…" :tarjetas="false">
                    <table class="ui-tabla pry">
                        <thead>
                        <tr>
                            <th class="nombre" data-ordenar>{{ $titulo }}</th>
                            @foreach($columnas as $i => $c)
                                <th class="mes {{ $i === 0 ? 'actual' : '' }}" data-ordenar="numero">{{ $meses[$c->month - 1] }}@if($i === 0 || $c->month === 1) <small style="opacity:.6">{{ $c->format('y') }}</small>@endif</th>
                            @endforeach
                            <th class="num" data-ordenar="numero">Total</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($filas as $d)
                            @php $totalFila = collect(range(0, 12))->sum(fn ($i) => (float) $d->{"mes$i"}); @endphp
                            <tr>
                                <td class="nombre">{{ ucwords($d->descripcion) }}</td>
                                @foreach($columnas as $i => $c)
                                    @php $v = (float) $d->{"mes$i"}; $alfa = $v > 0 ? 0.08 + 0.5 * ($v / $maximo) : 0; @endphp
                                    <td class="celda {{ $i === 0 ? 'actual' : '' }}" data-valor="{{ $v }}" style="background: rgba(79,70,229,{{ round($alfa, 3) }})">
                                        @if($v > 0)
                                            <a href="{{ url('movimientodetalles/detalle/' . $d->id . '/' . $tipo . '/' . $c->format('Ymd')) }}" title="{{ ucwords($d->descripcion) }} · {{ $meses[$c->month - 1] }} {{ $c->year }}: {{ $clp($v) }}">{{ $miles($v) }}</a>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="num" data-valor="{{ $totalFila }}"><strong>{{ $clp($totalFila) }}</strong></td>
                            </tr>
                        @endforeach
                        <tr data-ui-fija>
                            <td class="nombre" style="font-weight:800;background:#fcfcfd">Total</td>
                            @foreach($totales as $i => $t)
                                <td class="num {{ $i === 0 ? 'actual' : '' }}" style="font-weight:800;background:#fcfcfd" title="{{ $clp($t) }}">{{ $miles($t) }}</td>
                            @endforeach
                            <td class="num" style="font-weight:800;background:#fcfcfd">{{ $clp($totales->sum()) }}</td>
                        </tr>
                        </tbody>
                    </table>
                </x-ui.tabla>
            @endif
        </x-ui.panel>
        <p class="ui-sub"><i class="fa fa-info-circle"></i> Montos en miles (k). Pasa el mouse sobre una celda para ver el valor exacto; haz clic para ver esas cuotas.</p>
    </x-ui.pagina>
</div>
@endsection
