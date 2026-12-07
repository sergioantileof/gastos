@section('titulo', 'Compras')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $clp = fn ($n) => '$' . number_format((float) $n, 0, ',', '.');
    $delMes = $datos->filter(fn ($d) => \Illuminate\Support\Carbon::parse($d->fecha)->isSameMonth(now()));
@endphp
<div class="container">
    <x-ui.pagina titulo="Compras" subtitulo="Tus listas de compras y lo que gastaste en cada una.">
        <x-slot:acciones>
            <a href="{{ url('productos') }}" class="ui-btn"><i class="fa fa-cube"></i> Productos</a>
            <a href="{{ url('compras/create') }}" class="ui-btn ui-btn--primario"><i class="fa fa-plus"></i> Nueva compra</a>
        </x-slot:acciones>

        <div class="ui-kpis ui-kpis--3">
            <div class="ui-kpi ui-kpi--oscuro"><span>Este mes</span><strong>{{ $clp($delMes->sum('total')) }}</strong><small>{{ $delMes->count() }} {{ $delMes->count() == 1 ? 'compra' : 'compras' }}</small></div>
            <div class="ui-kpi"><span>Promedio por compra</span><strong>{{ $clp($datos->avg('total') ?? 0) }}</strong></div>
            <div class="ui-kpi"><span>Compras registradas</span><strong>{{ $datos->count() }}</strong><small>{{ $clp($datos->sum('total')) }} en total</small></div>
        </div>

        <x-ui.panel>
            @if($datos->isEmpty())
                <x-ui.vacio icono="fa-shopping-cart" titulo="Aún no registras compras">
                    <a href="{{ url('compras/create') }}" class="ui-link">Crear tu primera lista</a>
                </x-ui.vacio>
            @else
                <x-ui.tabla buscar="Buscar por proveedor, fecha o estado…">
                    <table class="ui-tabla ui-tabla--tarjetas">
                        <thead>
                        <tr>
                            <th data-ordenar="numero">Fecha</th>
                            <th data-ordenar>Proveedor</th>
                            <th data-ordenar="numero" class="num">Total</th>
                            <th data-ordenar>Estado</th>
                            <th class="fin"><span class="sr-only">Acciones</span></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($datos->sortByDesc('fecha') as $dato)
                            @php $f = \Illuminate\Support\Carbon::parse($dato->fecha); @endphp
                            <tr>
                                <td data-label="Fecha" data-valor="{{ $f->format('Ymd') }}">{{ $f->format('d-m-Y') }}</td>
                                <td class="ui-celda-principal">
                                    <a href="{{ url('comprasDetalles/create/' . $dato->id) }}" class="ui-principal">{{ ucwords($dato->proveedor ?? '—') }}</a>
                                    <span class="ui-meta">Compra #{{ $dato->id }}</span>
                                </td>
                                <td data-label="Total" class="num" data-valor="{{ (float) $dato->total }}"><strong>{{ $clp($dato->total) }}</strong></td>
                                <td data-label="Estado"><span class="ui-tag">{{ ucwords($dato->estado ?? '—') }}</span></td>
                                <td class="fin">
                                    <div class="ui-iconos">
                                        <a href="{{ url('comprasDetalles/create/' . $dato->id) }}" class="ui-icono" title="Productos de la compra"><i class="fa fa-list-ul"></i></a>
                                        <a href="{{ url('comprasDetalles/copiar/' . $dato->id) }}" class="ui-icono" title="Copiar como nueva compra"><i class="fa fa-clone"></i></a>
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
