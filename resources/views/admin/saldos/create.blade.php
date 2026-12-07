@section('titulo', 'Nuevo saldo')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Nuevo saldo" subtitulo="Registra el saldo de una cuenta en una fecha." :volver="url('saldos')" volver-texto="Saldos">
        <x-ui.panel class="ui-form">@include('admin.saldos._formulario')</x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
