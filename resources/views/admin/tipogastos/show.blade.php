@section('titulo', 'Tipo de gasto')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="{{ ucwords($dato->descripcion) }}" subtitulo="Tipo de gasto" volver="{{ url('tipogastos') }}" volver-texto="Tipos de gasto">
        
        <x-slot:acciones>
            <a href="{{ url('tipogastos/edit/' . $dato->slug) }}" class="ui-btn ui-btn--primario"><i class="fa fa-pencil"></i> Editar</a>
        </x-slot:acciones>
        
        <x-ui.panel class="ui-form">
            <div class="ui-panel-cuerpo">
                <dl class="ui-datos">
                    <x-ui.dato etiqueta="Descripción">{{ ucwords($dato->descripcion) }}</x-ui.dato>
                    <x-ui.dato etiqueta="Estado"><x-ui.estado :id="$dato->estado_id" /></x-ui.dato>
                    <x-ui.dato etiqueta="Creado">{{ optional($dato->created_at)->format('d-m-Y H:i') ?? '—' }}</x-ui.dato>
                    <x-ui.dato etiqueta="Actualizado">{{ optional($dato->updated_at)->format('d-m-Y H:i') ?? '—' }}</x-ui.dato>
                </dl>
            </div>
        </x-ui.panel>

        <x-ui.panel titulo="Categorías de este tipo" icono="fa-folder-open-o">
            <x-slot:herramientas>
                <a href="{{ url('categoriagastos/create?tipo=' . $dato->id) }}" class="ui-btn"><i class="fa fa-plus"></i> Nueva categoría</a>
            </x-slot:herramientas>
            @if($dato->categorias->isEmpty())
                <x-ui.vacio icono="fa-folder-o" titulo="Este tipo aún no tiene categorías">
                    <a href="{{ url('categoriagastos/create?tipo=' . $dato->id) }}" class="ui-link">Crear la primera</a>
                </x-ui.vacio>
            @else
                <table class="ui-tabla ui-tabla--tarjetas">
                    <thead>
                    <tr>
                        <th>Categoría</th>
                        <th>Estado</th>
                        <th class="fin"><span class="sr-only">Acciones</span></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($dato->categorias as $categoria)
                        <tr>
                            <td class="ui-celda-principal">
                                <a href="{{ url('categoriagastos/show/' . $categoria->slug) }}" class="ui-principal">{{ ucwords($categoria->descripcion) }}</a>
                            </td>
                            <td data-label="Estado"><x-ui.estado :id="$categoria->estado_id" /></td>
                            <td class="fin">
                                <div class="ui-iconos">
                                    <a href="{{ url('categoriagastos/edit/' . $categoria->slug) }}" class="ui-icono" title="Editar"><i class="fa fa-pencil"></i></a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            @endif
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
