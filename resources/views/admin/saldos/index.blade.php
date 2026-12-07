@section('titulo', 'Saldos')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $clp = fn ($n) => ($n < 0 ? '-' : '') . '$' . number_format(abs((float) $n), 0, ',', '.');
    $ordenados = $datos->sortByDesc(fn ($d) => $d->fecha . sprintf('%012d', $d->id))->values();
    $ultimo = $ordenados->first();
    // Último saldo de cada institución = patrimonio actual.
    $porInstitucion = $ordenados->where('estado_id', '!=', 2)->unique('institucion_id');
@endphp
<div class="container">
    <x-ui.pagina titulo="Saldos" subtitulo="Historial de saldos de tus cuentas.">
        <x-slot:acciones>
            <a href="{{ url('saldos/create') }}" class="ui-btn ui-btn--primario"><i class="fa fa-plus"></i> Nuevo saldo</a>
        </x-slot:acciones>

        @if($ultimo)
            <div class="ui-kpis ui-kpis--3">
                <div class="ui-kpi ui-kpi--oscuro">
                    <span>Total actual</span>
                    <strong>{{ $clp($porInstitucion->sum('monto')) }}</strong>
                    <small>último saldo de {{ $porInstitucion->count() }} {{ $porInstitucion->count() == 1 ? 'institución' : 'instituciones' }}</small>
                </div>
                <div class="ui-kpi">
                    <span>Último registro</span>
                    <strong>{{ $clp($ultimo->monto) }}</strong>
                    <small>{{ ucwords($ultimo->institucion_descripcion ?? '') }} · {{ \Illuminate\Support\Carbon::parse($ultimo->fecha)->format('d-m-Y') }}</small>
                </div>
                <div class="ui-kpi">
                    <span>Variación del último</span>
                    <strong class="{{ $ultimo->diferencia < 0 ? 'ui-negativo' : 'ui-positivo' }}">{{ $clp($ultimo->diferencia) }}</strong>
                    <small>{{ number_format((float) $ultimo->variacion * 100, 2, ',', '.') }}% respecto al anterior</small>
                </div>
            </div>
        @endif

        <x-ui.panel>
            @if($datos->isEmpty())
                <x-ui.vacio icono="fa-university" titulo="Aún no registras saldos">
                    <a href="{{ url('saldos/create') }}" class="ui-link">Registrar el primero</a>
                </x-ui.vacio>
            @else
                <x-ui.tabla buscar="Buscar por institución, descripción o fecha…">
                    <table class="ui-tabla ui-tabla--tarjetas">
                        <thead>
                        <tr>
                            <th data-ordenar="numero">Fecha</th>
                            <th data-ordenar>Cuenta</th>
                            <th data-ordenar="numero" class="num">Saldo</th>
                            <th data-ordenar="numero" class="num">Diferencia</th>
                            <th data-ordenar="numero" class="num">Variación</th>
                            <th data-ordenar>Estado</th>
                            <th class="fin"><span class="sr-only">Acciones</span></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($ordenados as $dato)
                            @php $f = \Illuminate\Support\Carbon::parse($dato->fecha); @endphp
                            <tr>
                                <td data-label="Fecha" data-valor="{{ $f->format('Ymd') }}">{{ $f->format('d-m-Y') }}</td>
                                <td class="ui-celda-principal">
                                    <a href="{{ url('saldos/show/' . $dato->id) }}" class="ui-principal">{{ ucwords($dato->institucion_descripcion ?? '—') }}</a>
                                    <span class="ui-meta">{{ ucwords($dato->descripcion) }}</span>
                                </td>
                                <td data-label="Saldo" class="num" data-valor="{{ (float) $dato->monto }}"><strong>{{ $clp($dato->monto) }}</strong></td>
                                <td data-label="Diferencia" class="num" data-valor="{{ (float) $dato->diferencia }}">
                                    <span class="{{ $dato->diferencia < 0 ? 'ui-negativo' : ($dato->diferencia > 0 ? 'ui-positivo' : '') }}">
                                        {{ $dato->diferencia > 0 ? '+' : '' }}{{ $clp($dato->diferencia) }}
                                    </span>
                                </td>
                                <td data-label="Variación" class="num" data-valor="{{ (float) $dato->variacion }}">
                                    <span class="{{ $dato->variacion < 0 ? 'ui-negativo' : ($dato->variacion > 0 ? 'ui-positivo' : '') }}">
                                        <i class="fa {{ $dato->variacion < 0 ? 'fa-caret-down' : ($dato->variacion > 0 ? 'fa-caret-up' : 'fa-minus') }}"></i>
                                        {{ number_format(abs((float) $dato->variacion) * 100, 2, ',', '.') }}%
                                    </span>
                                </td>
                                <td data-label="Estado"><x-ui.estado :id="$dato->estado_id" :texto="$dato->estado_descripcion" /></td>
                                <td class="fin">
                                    <div class="ui-iconos">
                                        <a href="{{ url('saldos/show/' . $dato->id) }}" class="ui-icono" title="Ver"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('saldos/edit/' . $dato->id) }}" class="ui-icono" title="Editar"><i class="fa fa-pencil"></i></a>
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
