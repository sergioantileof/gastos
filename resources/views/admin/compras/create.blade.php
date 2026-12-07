@section('titulo', 'Nueva compra')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $proveedores = \App\Models\Proveedore::where('user_id', auth()->id())->orderBy('descripcion')->get(['id', 'descripcion']);
@endphp
<div class="container">
    <x-ui.pagina titulo="Nueva compra" subtitulo="Después de guardarla podrás agregar los productos." :volver="url('compras')" volver-texto="Compras">
        <x-ui.panel class="ui-form">
            <form action="{{ url('compras/store') }}" method="POST" class="ui-panel-cuerpo" data-ui-form>
                @csrf
                <div class="ui-filas">
                    <x-ui.campo etiqueta="Fecha" nombre="fecha">
                        <input type="date" name="fecha" id="fecha" required class="ui-input @error('fecha') is-error @enderror" value="{{ old('fecha', now()->format('Y-m-d')) }}">
                    </x-ui.campo>
                    <x-ui.campo etiqueta="Proveedor" nombre="proveedor_id">
                        <x-ui.select nombre="proveedor_id" :opciones="$proveedores" required />
                    </x-ui.campo>
                    <x-ui.campo etiqueta="Estado" nombre="estado_id" ancho>
                        <x-ui.select-estado :valor="1" :excluir="[2]" />
                    </x-ui.campo>
                </div>
                <div class="ui-form-acciones">
                    <a href="{{ url('compras') }}" class="ui-btn">Cancelar</a>
                    <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-arrow-right"></i> Crear y agregar productos</button>
                </div>
            </form>
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
