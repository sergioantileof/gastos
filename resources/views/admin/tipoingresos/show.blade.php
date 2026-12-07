@section('titulo', 'Tipo de ingreso')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="{{ ucwords($dato->descripcion) }}" subtitulo="Tipo de ingreso" volver="{{ url('tipoingresos') }}" volver-texto="Tipos de ingreso">
        
        <x-slot:acciones>
            <a href="{{ url('tipoingresos/edit/' . $dato->slug) }}" class="ui-btn ui-btn--primario"><i class="fa fa-pencil"></i> Editar</a>
        </x-slot:acciones>
        
        <x-ui.panel class="ui-form">
            <div class="ui-panel-cuerpo">
                <dl class="ui-datos">
                    <x-ui.dato etiqueta="Descripción">{{ ucwords($dato->descripcion) }}</x-ui.dato>
                    <x-ui.dato etiqueta="Estado"><x-ui.estado :id="$dato->estado_id" /></x-ui.dato>
                    <x-ui.dato etiqueta="Creado">{{ optional($dato->created_at)->format('d-m-Y H:i') ?? '—' }}</x-ui.dato>
                    <x-ui.dato etiqueta="Actualizado">{{ optional($dato->updated_at)->format('d-m-Y H:i') ?? '—' }}</x-ui.dato>
                </dl>
            </div>
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
