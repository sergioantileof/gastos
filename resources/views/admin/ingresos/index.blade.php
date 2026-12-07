@section('titulo', 'Ingresos')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $meses = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    $clp = fn ($n) => '$' . number_format((float) $n, 0, ',', '.');
    $mesActual = now()->startOfMonth()->toDateString();
    $mesSiguiente = now()->startOfMonth()->addMonthNoOverflow()->toDateString();
    $activos = $datos->where('estado_id', '!=', 2);
    $delMes = fn ($m) => $activos->filter(fn ($d) => \Illuminate\Support\Carbon::parse($d->periodo_inicio)->toDateString() === $m)->sum('total');
    $porMes = $activos->groupBy(fn ($d) => substr((string) $d->periodo_inicio, 0, 7));
@endphp
<div class="container">
    <x-ui.pagina titulo="Ingresos" subtitulo="Desde este mes en adelante.">
        <x-slot:acciones>
            <a href="{{ url('movimientos/periodos') }}" class="ui-btn"><i class="fa fa-bar-chart"></i> Períodos</a>
            <a href="{{ url('ingresos/create') }}" class="ui-btn ui-btn--primario"><i class="fa fa-plus"></i> Nuevo ingreso</a>
        </x-slot:acciones>

        <div class="ui-kpis ui-kpis--3">
            <div class="ui-kpi ui-kpi--oscuro">
                <span>Ingresos de {{ $meses[now()->month - 1] }}</span>
                <strong>{{ $clp($delMes($mesActual)) }}</strong>
            </div>
            <div class="ui-kpi">
                <span>{{ ucfirst($meses[now()->addMonthNoOverflow()->month - 1]) }}</span>
                <strong>{{ $clp($delMes($mesSiguiente)) }}</strong>
            </div>
            <div class="ui-kpi">
                <span>Meses con ingresos</span>
                <strong>{{ $porMes->count() }}</strong>
                <small>{{ $datos->count() }} registros</small>
            </div>
        </div>

        <x-ui.panel>
            @if($datos->isEmpty())
                <x-ui.vacio icono="fa-arrow-circle-down" titulo="No hay ingresos registrados desde este mes">
                    <a href="{{ url('ingresos/create') }}" class="ui-link">Registrar un ingreso</a>
                </x-ui.vacio>
            @else
                <x-ui.tabla buscar="Buscar por descripción, pagador o mes…">
                    <table class="ui-tabla ui-tabla--tarjetas">
                        <thead>
                        <tr>
                            <th data-ordenar="numero">Mes</th>
                            <th data-ordenar>Descripción</th>
                            <th data-ordenar>Pagador</th>
                            <th data-ordenar="numero" class="num">Monto</th>
                            <th data-ordenar>Estado</th>
                            <th class="fin"><span class="sr-only">Acciones</span></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($datos as $dato)
                            @php $f = \Illuminate\Support\Carbon::parse($dato->periodo_inicio); @endphp
                            <tr class="{{ $f->toDateString() === $mesActual ? 'destacada' : '' }}">
                                <td data-label="Mes" data-valor="{{ $f->format('Ym') }}">{{ ucfirst($meses[$f->month - 1]) }} {{ $f->year }}</td>
                                <td class="ui-celda-principal">
                                    <a href="{{ url('ingresos/show/' . $dato->id) }}" class="ui-principal">{{ ucwords($dato->descripcion) }}</a>
                                    <span class="ui-meta">{{ ucwords($dato->tipo_gasto_descripcion ?? '') }}</span>
                                </td>
                                <td data-label="Pagador">{{ ucwords($dato->proveedor_descripcion ?? '—') }}</td>
                                <td data-label="Monto" class="num" data-valor="{{ (float) $dato->total }}"><strong>{{ $clp($dato->total) }}</strong></td>
                                <td data-label="Estado"><x-ui.estado :id="$dato->estado_id" :texto="$dato->estado_descripcion" /></td>
                                <td class="fin">
                                    <div class="ui-iconos">
                                        <a href="{{ url('ingresos/show/' . $dato->id) }}" class="ui-icono" title="Ver"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('ingresos/edit/' . $dato->id) }}" class="ui-icono" title="Editar"><i class="fa fa-pencil"></i></a>
                                    </div>
                                </td>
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
