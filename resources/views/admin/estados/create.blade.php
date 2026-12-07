@section('titulo', 'Nuevo estado')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Nuevo estado" subtitulo="Completa los datos y guarda." volver="{{ url('estados') }}" volver-texto="Estados">
        <x-ui.panel class="ui-form">
            <form action="{{ url('estados/store') }}" method="POST" class="ui-panel-cuerpo" data-ui-form>
                @csrf
                <div class="ui-filas">
                    <x-ui.campo etiqueta="Descripción" nombre="descripcion" ancho>
                        <input type="text" name="descripcion" id="descripcion" maxlength="40" required autofocus
                               class="ui-input @error('descripcion') is-error @enderror" value="{{ old('descripcion') }}">
                    </x-ui.campo>
                </div>
                <div class="ui-form-acciones">
                    <a href="{{ url('estados') }}" class="ui-btn">Cancelar</a>
                    <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-check"></i> Guardar</button>
                </div>
            </form>
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
