@section('titulo', 'Categorías de gasto')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Categorías de gasto" subtitulo="{{ $datos->count() }} en total">
        <x-slot:acciones>
            <a href="{{ url('categoriagastos/create') }}" class="ui-btn ui-btn--primario"><i class="fa fa-plus"></i> Nueva categoría de gasto</a>
        </x-slot:acciones>

        <x-ui.panel>
            @if($datos->isEmpty())
                <x-ui.vacio icono="fa-folder-o" titulo="Aún no hay categorías de gasto">
                    <a href="{{ url('categoriagastos/create') }}" class="ui-link">Crear la primera</a>
                </x-ui.vacio>
            @else
                <x-ui.tabla buscar="Buscar categorías de gasto…">
                    <table class="ui-tabla ui-tabla--tarjetas">
                        <thead>
                        <tr>
                            <th data-ordenar>Descripción</th>
                            <th data-ordenar>Estado</th>
                            <th data-ordenar="numero">Actualizado</th>
                            <th class="fin"><span class="sr-only">Acciones</span></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($datos as $dato)
                            <tr>
                                <td class="ui-celda-principal">
                                    <a href="{{ url('categoriagastos/show/' . $dato->slug) }}" class="ui-principal">{{ ucwords($dato->descripcion) }}</a>
                                </td>
                                <td data-label="Estado"><x-ui.estado :id="$dato->estado_id" /></td>
                                <td data-label="Actualizado" data-valor="{{ optional($dato->updated_at)->timestamp ?? 0 }}">{{ optional($dato->updated_at)->format('d-m-Y') ?? '—' }}</td>
                                <td class="fin">
                                    <div class="ui-iconos">
                                        <a href="{{ url('categoriagastos/show/' . $dato->slug) }}" class="ui-icono" title="Ver"><i class="fa fa-eye"></i></a>
                                        <a href="{{ url('categoriagastos/edit/' . $dato->slug) }}" class="ui-icono" title="Editar"><i class="fa fa-pencil"></i></a>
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
