@section('titulo', 'Mis invitados')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Mis invitados" subtitulo="Personas con quienes compartes gastos. Ven su parte en «Compartidos conmigo».">
        <x-slot:acciones>
            <a href="{{ url('usuarioacceso/create') }}" class="ui-btn ui-btn--primario"><i class="fa fa-user-plus"></i> Invitar</a>
        </x-slot:acciones>
        <x-ui.panel>
            @if($datos->isEmpty())
                <x-ui.vacio icono="fa-users" titulo="Aún no compartes gastos con nadie">
                    <a href="{{ url('usuarioacceso/create') }}" class="ui-link">Invitar a alguien</a> para repartir gastos.
                </x-ui.vacio>
            @else
                <x-ui.tabla buscar="Buscar por nombre o correo…">
                    <table class="ui-tabla ui-tabla--tarjetas">
                        <thead>
                        <tr>
                            <th data-ordenar>Invitado</th>
                            <th data-ordenar>Posición en el reparto</th>
                            <th data-ordenar>Estado</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($datos as $dato)
                            <tr>
                                <td class="ui-celda-principal">
                                    <span class="ui-principal">{{ ucwords(trim($dato->name . ' ' . $dato->apellido)) }}</span>
                                    <span class="ui-meta">{{ $dato->email }}</span>
                                </td>
                                <td data-label="Posición"><span class="ui-tag">Participante {{ (int) filter_var($dato->campo, FILTER_SANITIZE_NUMBER_INT) }}</span></td>
                                <td data-label="Estado"><x-ui.estado :id="$dato->estado_id" :texto="$dato->estado_descripcion" /></td>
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
