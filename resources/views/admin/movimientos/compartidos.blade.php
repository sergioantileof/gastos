@section('titulo', 'Compartidos conmigo')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $n = (int) filter_var($campo, FILTER_SANITIZE_NUMBER_INT);
    $pct = "user{$n}_porcentaje";
    $clp = fn ($v) => '$' . number_format((float) $v, 0, ',', '.');
    $filas = collect($datoDetalles);
    $meses = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
@endphp
<div class="container">
    <x-ui.pagina titulo="Compartidos conmigo" subtitulo="Gastos de {{ $meses[now()->month - 1] }} en los que alguien te incluyó en el reparto.">
        <div class="ui-kpis ui-kpis--3">
            <div class="ui-kpi ui-kpi--oscuro"><span>Tu parte este mes</span><strong>{{ $clp($filas->sum($campo)) }}</strong></div>
            <div class="ui-kpi"><span>Gastos compartidos</span><strong>{{ $filas->count() }}</strong></div>
            <div class="ui-kpi"><span>Total de esos gastos</span><strong>{{ $clp($filas->sum('total')) }}</strong></div>
        </div>
        <x-ui.panel>
            @if($filas->isEmpty())
                <x-ui.vacio icono="fa-share-alt" titulo="Nadie ha compartido gastos contigo este mes">
                    Cuando alguien te invite y te incluya en el reparto de un gasto, aparecerá aquí.
                </x-ui.vacio>
            @else
                <x-ui.tabla buscar="Buscar gasto…">
                    <table class="ui-tabla ui-tabla--tarjetas">
                        <thead>
                        <tr>
                            <th data-ordenar>Gasto</th>
                            <th data-ordenar="numero" class="num">Total</th>
                            <th data-ordenar="numero" class="num">Tu %</th>
                            <th data-ordenar="numero" class="num">Tu parte</th>
                            <th data-ordenar>Estado</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($filas as $d)
                            <tr>
                                <td class="ui-celda-principal"><span class="ui-principal">{{ ucwords($d->descripcion) }}</span>
                                    @if($d->observacion)<span class="ui-meta">{{ $d->observacion }}</span>@endif</td>
                                <td data-label="Total" class="num" data-valor="{{ (float) $d->total }}">{{ $clp($d->total) }}</td>
                                <td data-label="Tu %" class="num" data-valor="{{ (float) $d->{$pct} }}">{{ rtrim(rtrim(number_format((float) $d->{$pct}, 2, ',', '.'), '0'), ',') }}%</td>
                                <td data-label="Tu parte" class="num" data-valor="{{ (float) $d->{$campo} }}"><strong>{{ $clp($d->{$campo}) }}</strong></td>
                                <td data-label="Estado"><x-ui.estado :id="$d->estado_id" :texto="$d->estado_descripcion" /></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </x-ui.tabla>
            @endif
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
