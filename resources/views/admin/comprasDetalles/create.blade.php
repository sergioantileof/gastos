@section('titulo', 'Productos de la compra')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $compra = \App\Models\Compra::leftJoin('proveedores', 'proveedores.id', 'compras.proveedor_id')
        ->where('compras.user_id', auth()->id())->where('compras.id', $id)
        ->first(['compras.*', 'proveedores.descripcion as proveedor']);
@endphp
<div class="container">
    <x-ui.pagina titulo="Productos de la compra"
                 :subtitulo="ucwords($compra->proveedor ?? 'Compra') . ' · ' . ($compra ? \Illuminate\Support\Carbon::parse($compra->fecha)->format('d-m-Y') : '')"
                 :volver="url('compras')" volver-texto="Compras">
        <x-slot:acciones>
            <a href="{{ url('comprasDetalles/copiar/' . $id) }}" class="ui-btn"><i class="fa fa-clone"></i> Copiar como nueva compra</a>
        </x-slot:acciones>
        <form action="{{ url('comprasDetalles/store') }}" method="POST" data-ui-form>
            @csrf
            <input type="hidden" name="compra_id" value="{{ $id }}">
            <input type="hidden" name="estado_id" value="{{ $compra->estado_id ?? 1 }}">
            <x-ui.panel titulo="Lista de compras" icono="fa-shopping-basket">
                @include('admin.comprasDetalles._lineas', ['lineas' => $comprasDetalles, 'copiar' => false])
                <x-slot:pie>
                    <a href="{{ url('compras') }}" class="ui-btn">Cancelar</a>
                    <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-check"></i> Guardar compra</button>
                </x-slot:pie>
            </x-ui.panel>
        </form>
    </x-ui.pagina>
</div>
@endsection
