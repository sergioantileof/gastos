@section('titulo', 'Editar movimiento')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $mes = fn ($f) => $f ? \Illuminate\Support\Carbon::parse($f)->format('Y-m') : '';
@endphp
<div class="container">
    <x-ui.pagina titulo="Editar movimiento" :subtitulo="ucwords($dato->descripcion)" :volver="url('movimientos')" volver-texto="Movimientos">
        <x-slot:acciones>
            <a href="{{ url('movimientodetalles/show/' . $dato->id) }}" class="ui-btn"><i class="fa fa-list-ul"></i> Ver cuotas</a>
        </x-slot:acciones>

        <div class="ui-aviso" style="background:#fffbeb;border-color:#fde68a;color:#92400e">
            <span><i class="fa fa-info-circle"></i>&nbsp; Esta pantalla cambia los datos del gasto. Las cuotas ya generadas no cambian:
                para ajustar montos usa <a href="{{ url('movimientodetalles/show/' . $dato->id) }}" class="ui-link">las cuotas</a>.</span>
        </div>

        <form action="{{ url('movimientos/update') }}" method="POST" data-ui-form>
            @csrf
            <input type="hidden" name="id" value="{{ $dato->id }}">

            <x-ui.panel titulo="Datos del gasto" icono="fa-file-text-o" class="ui-form">
                <div class="ui-panel-cuerpo">
                    <div class="ui-filas">
                        <x-ui.campo etiqueta="Descripción" nombre="descripcion" ancho>
                            <input type="text" name="descripcion" id="descripcion" maxlength="70" required class="ui-input @error('descripcion') is-error @enderror"
                                   value="{{ old('descripcion', $dato->descripcion) }}">
                        </x-ui.campo>
                        <x-ui.campo etiqueta="Monto total" nombre="total">
                            <div class="ui-prefijo"><span>$</span>
                                <input type="number" name="total" id="total" min="0" step="any" required class="ui-input @error('total') is-error @enderror"
                                       value="{{ old('total', (float) $dato->total) }}">
                            </div>
                        </x-ui.campo>
                        <x-ui.campo etiqueta="Fecha del gasto" nombre="fecha">
                            <input type="date" name="fecha" id="fecha" class="ui-input @error('fecha') is-error @enderror"
                                   value="{{ old('fecha', $dato->fecha ? \Illuminate\Support\Carbon::parse($dato->fecha)->format('Y-m-d') : '') }}">
                        </x-ui.campo>
                        <x-ui.campo etiqueta="Estado" nombre="estado_id" ancho>
                            <x-ui.select-estado :valor="$dato->estado_id" />
                        </x-ui.campo>
                    </div>
                </div>
            </x-ui.panel>

            <x-ui.panel titulo="Cuotas y períodos" icono="fa-calendar" class="ui-form">
                <div class="ui-panel-cuerpo">
                    <div class="ui-filas">
                        <x-ui.campo etiqueta="Plazo" nombre="plazo" nota="meses · 0 = indefinido">
                            <input type="number" name="plazo" id="plazo" min="0" max="120" required class="ui-input @error('plazo') is-error @enderror" value="{{ old('plazo', $dato->plazo) }}">
                        </x-ui.campo>
                        <x-ui.campo etiqueta="Día de vencimiento" nombre="dia_vence" nota="1 al 31">
                            <input type="number" name="dia_vence" id="dia_vence" min="1" max="31" required class="ui-input @error('dia_vence') is-error @enderror" value="{{ old('dia_vence', $dato->dia_vence) }}">
                        </x-ui.campo>
                        <x-ui.campo etiqueta="Primera cuota" nombre="periodo_inicio">
                            <input type="month" name="periodo_inicio" id="periodo_inicio" required class="ui-input @error('periodo_inicio') is-error @enderror" value="{{ old('periodo_inicio', $mes($dato->periodo_inicio)) }}">
                        </x-ui.campo>
                        <x-ui.campo etiqueta="Última cuota" nombre="periodo_termino" ayuda="Vacío = indefinido.">
                            <input type="month" name="periodo_termino" id="periodo_termino" class="ui-input @error('periodo_termino') is-error @enderror" value="{{ old('periodo_termino', $mes($dato->periodo_termino)) }}">
                        </x-ui.campo>
                    </div>
                </div>
            </x-ui.panel>

            <x-ui.panel titulo="Clasificación" icono="fa-tags" class="ui-form">
                <div class="ui-panel-cuerpo">
                    <div class="ui-filas">
                        <x-ui.campo etiqueta="Tipo de gasto" nombre="tipo_gasto_id"><x-ui.select nombre="tipo_gasto_id" :opciones="$tipoGastos" :valor="$dato->tipo_gasto_id" required /></x-ui.campo>
                        <x-ui.campo etiqueta="Categoría" nombre="categoria_gasto_id"><x-ui.select-categoria :categorias="$categoriaGastos" :tipos="$tipoGastos" :tipo="$dato->tipo_gasto_id" :valor="$dato->categoria_gasto_id" required /></x-ui.campo>
                        <x-ui.campo etiqueta="Proveedor" nombre="proveedor_id"><x-ui.select nombre="proveedor_id" :opciones="$proveedores" :valor="$dato->proveedor_id" required /></x-ui.campo>
                        <x-ui.campo etiqueta="Medio de pago" nombre="medio_pago_id"><x-ui.select nombre="medio_pago_id" :opciones="$medioPagos" :valor="$dato->medio_pago_id" required /></x-ui.campo>
                    </div>
                    <div class="ui-form-acciones">
                        <a href="{{ url('movimientos') }}" class="ui-btn">Cancelar</a>
                        <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-check"></i> Guardar cambios</button>
                    </div>
                </div>
            </x-ui.panel>
        </form>
    </x-ui.pagina>
</div>
@endsection
