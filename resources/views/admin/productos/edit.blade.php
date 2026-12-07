@section('titulo', 'Editar producto')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Editar producto" :subtitulo="ucwords($dato->descripcion)" :volver="url('productos')" volver-texto="Productos">
        <x-ui.panel class="ui-form">@include('admin.productos._formulario')</x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
