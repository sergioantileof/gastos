@section('titulo', 'Editar ingreso')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Editar ingreso" :subtitulo="ucwords($dato->descripcion)" :volver="url('ingresos')" volver-texto="Ingresos">
        <x-ui.panel class="ui-form">
            @include('admin.ingresos._formulario')
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
