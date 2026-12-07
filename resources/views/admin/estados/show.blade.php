@section('titulo', 'Estado')
@extends('principal')
@section('contenido')
@php $dato = $estado; /* el controlador envía otro nombre */ @endphp
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="{{ ucwords($dato->descripcion) }}" subtitulo="Estado" volver="{{ url('estados') }}" volver-texto="Estados">
        @can('admin')
        <x-slot:acciones>
            <a href="{{ url('estados/edit/' . $dato->slug) }}" class="ui-btn ui-btn--primario"><i class="fa fa-pencil"></i> Editar</a>
        </x-slot:acciones>
        @endcan
        <x-ui.panel class="ui-form">
            <div class="ui-panel-cuerpo">
                <dl class="ui-datos">
                    <x-ui.dato etiqueta="Descripción">{{ ucwords($dato->descripcion) }}</x-ui.dato>
                    <x-ui.dato etiqueta="Creado">{{ optional($dato->created_at)->format('d-m-Y H:i') ?? '—' }}</x-ui.dato>
                    <x-ui.dato etiqueta="Actualizado">{{ optional($dato->updated_at)->format('d-m-Y H:i') ?? '—' }}</x-ui.dato>
                </dl>
            </div>
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
