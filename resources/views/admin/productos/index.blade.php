@section('titulo', 'Productos')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Productos" subtitulo="{{ $datos->count() }} productos para tus listas de compras.">
        <x-slot:acciones>
            <a href="{{ url('categorias') }}" class="ui-btn"><i class="fa fa-folder-o"></i> Categorías</a>
            <a href="{{ url('compras') }}" class="ui-btn"><i class="fa fa-shopping-cart"></i> Compras</a>
            <a href="{{ url('productos/create') }}" class="ui-btn ui-btn--primario"><i class="fa fa-plus"></i> Nuevo producto</a>
        </x-slot:acciones>
        <x-ui.panel>
            @if($datos->isEmpty())
                <x-ui.vacio icono="fa-cube" titulo="Aún no tienes productos">
                    <a href="{{ url('productos/create') }}" class="ui-link">Crear el primero</a>
                </x-ui.vacio>
            @else
                <x-ui.tabla buscar="Buscar producto, categoría o proveedor…">
                    <table class="ui-tabla ui-tabla--tarjetas">
                        <thead>
                        <tr>
                            <th data-ordenar>Producto</th>
                            <th data-ordenar>Categoría</th>
                            <th data-ordenar>Proveedor</th>
                            <th data-ordenar="numero" class="num">Precio</th>
                            <th data-ordenar>Estado</th>
                            <th class="fin"><span class="sr-only">Acciones</span></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($datos as $dato)
                            <tr>
                                <td class="ui-celda-principal">
                                    <a href="{{ url('productos/edit/' . $dato->slug) }}" class="ui-principal">{{ ucwords($dato->descripcion) }}</a>
                                </td>
                                <td data-label="Categoría"><span class="ui-tag">{{ ucwords($dato->categoria ?? '—') }}</span></td>
                                <td data-label="Proveedor">{{ ucwords($dato->proveedor ?? '—') }}</td>
                                <td data-label="Precio" class="num" data-valor="{{ (float) $dato->precio }}"><strong>${{ number_format((float) $dato->precio, 0, ',', '.') }}</strong></td>
                                <td data-label="Estado"><span class="ui-tag">{{ ucwords($dato->estado ?? '—') }}</span></td>
                                <td class="fin">
                                    <div class="ui-iconos">
                                        <a href="{{ url('productos/edit/' . $dato->slug) }}" class="ui-icono" title="Editar"><i class="fa fa-pencil"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </x-ui.tabla>
            @endif
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
