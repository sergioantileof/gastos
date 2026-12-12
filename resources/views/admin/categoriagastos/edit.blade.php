@section('titulo', 'Editar categoría de gasto')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Editar categoría de gasto" subtitulo="{{ ucwords($dato->descripcion) }}" volver="{{ url('categoriagastos') }}" volver-texto="Categorías de gasto">
        <x-ui.panel class="ui-form">
            <form action="{{ url('categoriagastos/update') }}" method="POST" class="ui-panel-cuerpo" data-ui-form>
                @csrf
                <input type="hidden" name="id" value="{{ $dato->id }}">
                <div class="ui-filas">
                    <x-ui.campo etiqueta="Tipo de gasto" nombre="tipo_gasto_id" ayuda="La categoría quedará dentro de este tipo." ancho>
                        @if($tipoGastos->isEmpty())
                            <p class="ui-ayuda">Primero <a href="{{ url('tipogastos/create') }}" class="ui-link">crea un tipo de gasto</a>.</p>
                        @else
                            <x-ui.select nombre="tipo_gasto_id" :opciones="$tipoGastos" :valor="$dato->tipo_gasto_id" required autofocus />
                        @endif
                    </x-ui.campo>
                    <x-ui.campo etiqueta="Descripción" nombre="descripcion" ancho>
                        <input type="text" name="descripcion" id="descripcion" maxlength="40" required
                               class="ui-input @error('descripcion') is-error @enderror" value="{{ old('descripcion', $dato->descripcion) }}">
                    </x-ui.campo>
                    <x-ui.campo etiqueta="Estado" nombre="estado_id" ancho>
                        <x-ui.select-estado :valor="$dato->estado_id ?? 1" />
                    </x-ui.campo>
                </div>
                <div class="ui-form-acciones">
                    <a href="{{ url('categoriagastos') }}" class="ui-btn">Cancelar</a>
                    <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-check"></i> Guardar cambios</button>
                </div>
            </form>
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
