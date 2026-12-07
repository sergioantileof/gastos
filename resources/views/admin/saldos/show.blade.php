@section('titulo', 'Saldo')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $institucion = \App\Models\Institucione::where('id', $dato->institucion_id)->value('descripcion');
    $clp = fn ($n) => ($n < 0 ? '-' : '') . '$' . number_format(abs((float) $n), 0, ',', '.');
@endphp
<div class="container">
    <x-ui.pagina :titulo="ucwords($dato->descripcion)" :subtitulo="ucwords($institucion ?? 'Saldo')" :volver="url('saldos')" volver-texto="Saldos">
        <x-slot:acciones>
            <a href="{{ url('saldos/edit/' . $dato->id) }}" class="ui-btn ui-btn--primario"><i class="fa fa-pencil"></i> Editar</a>
        </x-slot:acciones>
        <div class="ui-kpis ui-kpis--3">
            <div class="ui-kpi ui-kpi--oscuro"><span>Saldo</span><strong>{{ $clp($dato->monto) }}</strong><small>{{ \Illuminate\Support\Carbon::parse($dato->fecha)->format('d-m-Y') }}</small></div>
            <div class="ui-kpi"><span>Diferencia</span><strong class="{{ $dato->diferencia < 0 ? 'ui-negativo' : 'ui-positivo' }}">{{ $clp($dato->diferencia) }}</strong><small>respecto al saldo anterior</small></div>
            <div class="ui-kpi"><span>Variación</span><strong class="{{ $dato->variacion < 0 ? 'ui-negativo' : 'ui-positivo' }}">{{ number_format((float) $dato->variacion * 100, 2, ',', '.') }}%</strong></div>
        </div>
        <x-ui.panel class="ui-form">
            <div class="ui-panel-cuerpo">
                <dl class="ui-datos">
                    <x-ui.dato etiqueta="Estado"><x-ui.estado :id="$dato->estado_id" /></x-ui.dato>
                    <x-ui.dato etiqueta="Institución">{{ ucwords($institucion ?? '—') }}</x-ui.dato>
                    <x-ui.dato etiqueta="Creado">{{ optional($dato->created_at)->format('d-m-Y H:i') ?? '—' }}</x-ui.dato>
                    <x-ui.dato etiqueta="Actualizado">{{ optional($dato->updated_at)->format('d-m-Y H:i') ?? '—' }}</x-ui.dato>
                </dl>
            </div>
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
