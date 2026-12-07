@section('titulo', 'Agregar cuotas')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $nombres = \App\Support\Participantes::nombres(auth()->user());
    $ultima = \App\Models\MovimientoDetalle::where('movimiento_id', $movimiento->id)->where('user_id', auth()->id())->where('estado_id', '!=', 2)->max('periodo');
    $siguiente = $ultima ? \Illuminate\Support\Carbon::parse($ultima)->addMonthNoOverflow()->format('Y-m') : now()->format('Y-m');
@endphp
<div class="container">
    <x-ui.pagina titulo="Agregar cuotas" :subtitulo="ucwords($movimiento->descripcion)" :volver="url('movimientodetalles/show/' . $movimiento->id)" volver-texto="Cuotas del gasto">
        <x-ui.panel class="ui-form">
            <form action="{{ url('movimientodetalles/storeAgregar') }}" method="POST" class="ui-panel-cuerpo" data-ui-form
                  x-data="{ total: @js((string) old('total', '')), plazo: @js((string) old('plazo', '1')),
                            p: { 1: @js((string) old('user1_porcentaje', '100')), 2: @js((string) old('user2_porcentaje', '')), 3: @js((string) old('user3_porcentaje', '')), 4: @js((string) old('user4_porcentaje', '')), 5: @js((string) old('user5_porcentaje', '')) },
                            suma() { return Object.values(this.p).reduce((s, v) => s + (Number(v) || 0), 0); },
                            clp(n) { return new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', maximumFractionDigits: 0 }).format(n || 0); } }">
                @csrf
                <input type="hidden" name="movimiento_id" value="{{ $movimiento->id }}">
                <input type="hidden" name="descripcion" value="{{ $movimiento->descripcion }}">
                <div class="ui-filas ui-filas--3">
                    <x-ui.campo etiqueta="Monto de cada cuota" nombre="total">
                        <div class="ui-prefijo"><span>$</span>
                            <input type="number" name="total" id="total" min="0" step="any" required autofocus x-model="total" class="ui-input @error('total') is-error @enderror" value="{{ old('total') }}">
                        </div>
                    </x-ui.campo>
                    <x-ui.campo etiqueta="Cantidad de cuotas" nombre="plazo">
                        <input type="number" name="plazo" id="plazo" min="1" max="120" required x-model="plazo" class="ui-input @error('plazo') is-error @enderror" value="{{ old('plazo', 1) }}">
                    </x-ui.campo>
                    <x-ui.campo etiqueta="Desde el mes" nombre="periodo_inicio">
                        <input type="month" name="periodo_inicio" id="periodo_inicio" required class="ui-input @error('periodo_inicio') is-error @enderror" value="{{ old('periodo_inicio', $siguiente) }}">
                    </x-ui.campo>
                    <x-ui.campo etiqueta="Estado" nombre="estado_id" ancho>
                        <x-ui.select-estado :valor="1" :excluir="[2]" />
                    </x-ui.campo>
                    <div class="ui-campo ui-ancho">
                        <span class="ui-etiqueta">Reparto de cada cuota
                            <small :style="`color:${suma() > 100 ? 'var(--error)' : 'var(--tenue)'}`" x-text="'Suma ' + suma().toLocaleString('es-CL') + '%' + (suma() > 100 ? ' (máximo 100%)' : '')"></small></span>
                        <div class="ui-filas" style="grid-template-columns:repeat(auto-fill,minmax(150px,1fr))">
                            @foreach($nombres as $u => $nombre)
                                <div class="ui-campo">
                                    <label for="user{{ $u }}_porcentaje" style="font-weight:500">{{ $nombre }}</label>
                                    <input type="number" name="user{{ $u }}_porcentaje" id="user{{ $u }}_porcentaje" min="0" max="100" step="any" @if($u === 1) required @endif
                                           x-model="p[{{ $u }}]" class="ui-input ui-input--chico @error('user'.$u.'_porcentaje') is-error @enderror" value="{{ old('user'.$u.'_porcentaje', $u === 1 ? 100 : '') }}">
                                </div>
                            @endforeach
                        </div>
                        @error('user1_porcentaje') <div class="ui-error">{{ $message }}</div> @enderror
                    </div>
                </div>
                <p class="ui-ayuda" x-show="Number(total) > 0" x-cloak>
                    Se agregarán <strong x-text="Number(plazo) || 0"></strong> cuotas de <strong x-text="clp(Number(total))"></strong>
                    (<strong x-text="clp(Number(total) * (Number(plazo) || 0))"></strong> en total).
                </p>
                <div class="ui-form-acciones">
                    <a href="{{ url('movimientodetalles/show/' . $movimiento->id) }}" class="ui-btn">Cancelar</a>
                    <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-plus"></i> Agregar cuotas</button>
                </div>
            </form>
        </x-ui.panel>
    </x-ui.pagina>
</div>
@endsection
