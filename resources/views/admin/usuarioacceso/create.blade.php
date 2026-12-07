@section('titulo', 'Invitar')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $ocupados = \App\Models\UserAcceso::where('user_id', auth()->id())->pluck('campo')->all();
@endphp
<div class="container">
    <x-ui.pagina titulo="Invitar a compartir gastos" subtitulo="La persona debe tener una cuenta en App Gastos con ese correo." :volver="url('usuarioacceso')" volver-texto="Mis invitados">
        <x-ui.panel class="ui-form">
            <form action="{{ url('usuarioacceso/store') }}" method="POST" class="ui-panel-cuerpo" data-ui-form>
                @csrf
                <div class="ui-filas">
                    <x-ui.campo etiqueta="Correo del invitado" nombre="user_invitado_id" para="user_invitado_id" ancho>
                        <input type="email" name="user_invitado_id" id="user_invitado_id" required autofocus placeholder="nombre@correo.cl"
                               class="ui-input @error('user_invitado_id') is-error @enderror" value="{{ old('user_invitado_id') }}">
                    </x-ui.campo>
                    <x-ui.campo etiqueta="Posición en el reparto" nombre="campo" ancho
                                ayuda="Define qué columna de porcentaje usa esta persona al repartir un gasto (participante 2 a 5).">
                        <div class="ui-segmento" role="radiogroup">
                            @foreach(['user2_monto' => 2, 'user3_monto' => 3, 'user4_monto' => 4, 'user5_monto' => 5] as $valor => $n)
                                <label>
                                    <input type="radio" name="campo" value="{{ $valor }}" required @checked(old('campo') === $valor) @disabled(in_array($valor, $ocupados))>
                                    <span @if(in_array($valor, $ocupados)) style="opacity:.45" title="Ya asignado" @endif>Participante {{ $n }}</span>
                                </label>
                            @endforeach
                        </div>
                    </x-ui.campo>
                    <x-ui.campo etiqueta="Estado" nombre="estado_id" ancho>
                        <x-ui.select-estado :valor="1" :excluir="[2]" />
                    </x-ui.campo>
                </div>
                <div class="ui-form-acciones">
                    <a href="{{ url('usuarioacceso') }}" class="ui-btn">Cancelar</a>
                    <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-paper-plane"></i> Invitar</button>
                </div>
            </form>
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
