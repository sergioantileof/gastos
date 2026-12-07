@section('titulo', 'Nuevo ingreso')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Nuevo ingreso" subtitulo="Se crea un registro por cada mes del plazo." :volver="url('ingresos')" volver-texto="Ingresos">
        <x-ui.panel class="ui-form">
            @include('admin.ingresos._formulario')
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
