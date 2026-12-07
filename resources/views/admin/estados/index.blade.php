@section('titulo', 'Estados')
@extends('principal')
@section('contenido')
@php $datos = $estados; /* el controlador envía otro nombre */ @endphp
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Estados" subtitulo="{{ $datos->count() }} en total">
        <x-slot:acciones>
            @cannot('admin')
                <span class="ui-tag"><i class="fa fa-lock"></i> Solo administradores pueden modificarlos</span>
            @endcannot
            @can('admin')
                <a href="{{ url('estados/create') }}" class="ui-btn ui-btn--primario"><i class="fa fa-plus"></i> Nuevo estado</a>
            @endcan
        </x-slot:acciones>

        <x-ui.panel>
            @if($datos->isEmpty())
                <x-ui.vacio icono="fa-flag-o" titulo="Aún no hay estados">
                    @can('admin')<a href="{{ url('estados/create') }}" class="ui-link">Crear el primero</a>@endcan
                </x-ui.vacio>
            @else
                <x-ui.tabla buscar="Buscar estados…">
                    <table class="ui-tabla ui-tabla--tarjetas">
                        <thead>
                        <tr>
                            <th data-ordenar>Descripción</th>
                            <th data-ordenar="numero">Actualizado</th>
                            <th class="fin"><span class="sr-only">Acciones</span></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($datos as $dato)
                            <tr>
                                <td class="ui-celda-principal">
                                    <a href="{{ url('estados/show/' . $dato->slug) }}" class="ui-principal">{{ ucwords($dato->descripcion) }}</a>
                                </td>
                                <td data-label="Actualizado" data-valor="{{ optional($dato->updated_at)->timestamp ?? 0 }}">{{ optional($dato->updated_at)->format('d-m-Y') ?? '—' }}</td>
                                <td class="fin">
                                    <div class="ui-iconos">
                                        <a href="{{ url('estados/show/' . $dato->slug) }}" class="ui-icono" title="Ver"><i class="fa fa-eye"></i></a>
                                        @can('admin')
                                        <a href="{{ url('estados/edit/' . $dato->slug) }}" class="ui-icono" title="Editar"><i class="fa fa-pencil"></i></a>
                                        @endcan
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
