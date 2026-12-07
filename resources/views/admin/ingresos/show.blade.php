@section('titulo', 'Ingreso')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $tipo = \App\Models\TipoIngreso::where('user_id', auth()->id())->where('id', $dato->tipo_ingreso_id)->value('descripcion');
    $pagador = \App\Models\Proveedore::where('user_id', auth()->id())->where('id', $dato->proveedor_id)->value('descripcion');
    $meses = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    $f = \Illuminate\Support\Carbon::parse($dato->periodo_inicio);
@endphp
<div class="container">
    <x-ui.pagina :titulo="ucwords($dato->descripcion)" subtitulo="Ingreso" :volver="url('ingresos')" volver-texto="Ingresos">
        <x-slot:acciones>
            <a href="{{ url('ingresos/edit/' . $dato->id) }}" class="ui-btn ui-btn--primario"><i class="fa fa-pencil"></i> Editar</a>
        </x-slot:acciones>
        <div class="ui-kpis ui-kpis--3">
            <div class="ui-kpi ui-kpi--oscuro"><span>Monto</span><strong>${{ number_format((float) $dato->total, 0, ',', '.') }}</strong><small>{{ ucfirst($meses[$f->month - 1]) }} {{ $f->year }}</small></div>
            <div class="ui-kpi"><span>Tipo</span><strong style="font-size:18px">{{ ucwords($tipo ?? '—') }}</strong></div>
            <div class="ui-kpi"><span>Estado</span><strong style="font-size:18px"><x-ui.estado :id="$dato->estado_id" /></strong></div>
        </div>
        <x-ui.panel class="ui-form">
            <div class="ui-panel-cuerpo">
                <dl class="ui-datos">
                    <x-ui.dato etiqueta="Descripción">{{ ucwords($dato->descripcion) }}</x-ui.dato>
                    <x-ui.dato etiqueta="Pagador">{{ ucwords($pagador ?? '—') }}</x-ui.dato>
                    <x-ui.dato etiqueta="Creado">{{ optional($dato->created_at)->format('d-m-Y H:i') ?? '—' }}</x-ui.dato>
                    <x-ui.dato etiqueta="Actualizado">{{ optional($dato->updated_at)->format('d-m-Y H:i') ?? '—' }}</x-ui.dato>
                </dl>
            </div>
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
