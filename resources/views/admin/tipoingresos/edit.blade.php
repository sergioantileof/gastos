@section('titulo', 'Editar tipo de ingreso')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Editar tipo de ingreso" subtitulo="{{ ucwords($dato->descripcion) }}" volver="{{ url('tipoingresos') }}" volver-texto="Tipos de ingreso">
        <x-ui.panel class="ui-form">
            <form action="{{ url('tipoingresos/update') }}" method="POST" class="ui-panel-cuerpo" data-ui-form>
                @csrf
                <input type="hidden" name="id" value="{{ $dato->id }}">
                <div class="ui-filas">
                    <x-ui.campo etiqueta="Descripción" nombre="descripcion" ancho>
                        <input type="text" name="descripcion" id="descripcion" maxlength="40" required autofocus
                               class="ui-input @error('descripcion') is-error @enderror" value="{{ old('descripcion', $dato->descripcion) }}">
                    </x-ui.campo>
                    <x-ui.campo etiqueta="Estado" nombre="estado_id" ancho>
                        <x-ui.select-estado :valor="$dato->estado_id ?? 1" />
                    </x-ui.campo>
                </div>
                <div class="ui-form-acciones">
                    <a href="{{ url('tipoingresos') }}" class="ui-btn">Cancelar</a>
                    <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-check"></i> Guardar cambios</button>
                </div>
            </form>
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
