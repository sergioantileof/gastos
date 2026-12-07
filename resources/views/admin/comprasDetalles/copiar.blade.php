@section('titulo', 'Copiar compra')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $proveedores = \App\Models\Proveedore::where('user_id', auth()->id())->orderBy('descripcion')->get(['id', 'descripcion']);
@endphp
<div class="container">
    <x-ui.pagina titulo="Copiar compra" subtitulo="Se crea una compra nueva con los mismos productos; ajusta lo que cambió." :volver="url('compras')" volver-texto="Compras">
        <form action="{{ url('comprasDetalles/storeCopiar') }}" method="POST" data-ui-form>
            @csrf
            <x-ui.panel titulo="Datos de la compra" icono="fa-shopping-cart">
                <div class="ui-panel-cuerpo">
                    <div class="ui-filas ui-filas--3">
                        <x-ui.campo etiqueta="Fecha" nombre="fecha">
                            <input type="date" name="fecha" id="fecha" required class="ui-input @error('fecha') is-error @enderror" value="{{ old('fecha', now()->format('Y-m-d')) }}">
                        </x-ui.campo>
                        <x-ui.campo etiqueta="Proveedor" nombre="proveedor_id">
                            <x-ui.select nombre="proveedor_id" :opciones="$proveedores" :valor="$compra->proveedor_id" required />
                        </x-ui.campo>
                        <x-ui.campo etiqueta="Estado" nombre="estado_id">
                            <x-ui.select-estado :valor="1" :excluir="[2]" />
                        </x-ui.campo>
                    </div>
                </div>
            </x-ui.panel>
            <x-ui.panel titulo="Productos" icono="fa-shopping-basket">
                @include('admin.comprasDetalles._lineas', ['lineas' => $comprasDetalles, 'copiar' => true])
                <x-slot:pie>
                    <a href="{{ url('compras') }}" class="ui-btn">Cancelar</a>
                    <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-clone"></i> Crear compra</button>
                </x-slot:pie>
            </x-ui.panel>
        </form>
    </x-ui.pagina>
</div>
@endsection
