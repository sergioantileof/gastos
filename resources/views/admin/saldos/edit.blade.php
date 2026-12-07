@section('titulo', 'Editar saldo')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Editar saldo" :subtitulo="ucwords($dato->descripcion)" :volver="url('saldos')" volver-texto="Saldos">
        <x-ui.panel class="ui-form">@include('admin.saldos._formulario')</x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
