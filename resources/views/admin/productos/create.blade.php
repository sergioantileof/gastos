@section('titulo', 'Nuevo producto')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Nuevo producto" subtitulo="Los productos se usan en tus listas de compras." :volver="url('productos')" volver-texto="Productos">
        <x-ui.panel class="ui-form">@include('admin.productos._formulario')</x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
