@section('titulo', 'Exportar')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
<div class="container">
    <x-ui.pagina titulo="Exportar a Excel" subtitulo="Descarga tus movimientos o ingresos de un rango de fechas." :volver="url('movimientos')" volver-texto="Movimientos">
        <x-ui.panel class="ui-form">
            <form action="{{ url('movimientos/exportarExcel') }}" method="POST" class="ui-panel-cuerpo"
                  x-data="{ inicio: @js(old('periodo_inicio', now()->startOfMonth()->format('Y-m-d'))), termino: @js(old('periodo_termino', now()->endOfMonth()->format('Y-m-d'))),
                            rango(desde, hasta) { this.inicio = desde; this.termino = hasta; } }">
                @csrf
                <div class="ui-filas">
                    <x-ui.campo etiqueta="Informe" nombre="informe" ancho>
                        <div class="ui-segmento" role="radiogroup">
                            <label><input type="radio" name="informe" value="movimientos" required @checked(old('informe', 'movimientos') === 'movimientos')><span><i class="fa fa-list-ul"></i> Movimientos</span></label>
                            <label><input type="radio" name="informe" value="ingresos" @checked(old('informe') === 'ingresos')><span><i class="fa fa-arrow-circle-down"></i> Ingresos</span></label>
                        </div>
                    </x-ui.campo>
                    <x-ui.campo etiqueta="Desde" nombre="periodo_inicio">
                        <input type="date" name="periodo_inicio" id="periodo_inicio" required class="ui-input @error('periodo_inicio') is-error @enderror" x-model="inicio"
                               value="{{ old('periodo_inicio', now()->startOfMonth()->format('Y-m-d')) }}">
                    </x-ui.campo>
                    <x-ui.campo etiqueta="Hasta" nombre="periodo_termino">
                        <input type="date" name="periodo_termino" id="periodo_termino" required class="ui-input @error('periodo_termino') is-error @enderror" x-model="termino"
                               value="{{ old('periodo_termino', now()->endOfMonth()->format('Y-m-d')) }}">
                    </x-ui.campo>
                    <div class="ui-campo ui-ancho" x-cloak x-show="true">
                        <span class="ui-etiqueta">Rangos rápidos</span>
                        <div class="ui-acciones">
                            <button type="button" class="ui-btn" style="height:32px" @click="rango(@js(now()->startOfMonth()->format('Y-m-d')), @js(now()->endOfMonth()->format('Y-m-d')))">Este mes</button>
                            <button type="button" class="ui-btn" style="height:32px" @click="rango(@js(now()->subMonthNoOverflow()->startOfMonth()->format('Y-m-d')), @js(now()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d')))">Mes anterior</button>
                            <button type="button" class="ui-btn" style="height:32px" @click="rango(@js(now()->startOfYear()->format('Y-m-d')), @js(now()->endOfYear()->format('Y-m-d')))">Este año</button>
                            <button type="button" class="ui-btn" style="height:32px" @click="rango(@js(now()->startOfMonth()->format('Y-m-d')), @js(now()->addMonthsNoOverflow(11)->endOfMonth()->format('Y-m-d')))">Próximos 12 meses</button>
                        </div>
                    </div>
                    <x-ui.campo etiqueta="Nombre del archivo" nombre="archivo" nota="opcional" ancho>
                        <input type="text" name="archivo" id="archivo" maxlength="100" placeholder="InformeDefault" class="ui-input @error('archivo') is-error @enderror" value="{{ old('archivo') }}">
                    </x-ui.campo>
                </div>
                <div class="ui-form-acciones">
                    <a href="{{ url('movimientos') }}" class="ui-btn">Cancelar</a>
                    <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-file-excel-o"></i> Descargar Excel</button>
                </div>
            </form>
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
