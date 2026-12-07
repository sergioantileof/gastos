@section('titulo', 'Modificar cuotas')
@extends('principal')
@section('contenido')
@include('web.header.nav-admin')
@php
    $nombres = \App\Support\Participantes::nombres(auth()->user());
    $meses = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    $usados = collect([2, 3, 4, 5])->filter(fn ($u) => $datoDetalles->contains(fn ($c) => $c->{"user{$u}_porcentaje"} !== null && $c->{"user{$u}_porcentaje"} !== ''))->values();
    $columnas = collect([1])->merge($usados);
    $num = fn ($v) => $v === null || $v === '' ? '' : rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');
@endphp
<div class="container">
    <x-ui.pagina titulo="Modificar {{ $datoDetalles->count() }} {{ $datoDetalles->count() == 1 ? 'cuota' : 'cuotas' }}" :subtitulo="ucwords($datos->descripcion)"
                 :volver="url('movimientodetalles/show/' . $datos->id)" volver-texto="Cuotas del gasto">
        <form action="{{ url('movimientodetalles/updateModificar') }}" method="POST" data-ui-form
              x-data="{ aplicar(campo, valor) { $root.querySelectorAll('[data-campo=' + campo + ']').forEach(i => { i.value = valor; }); } }">
            @csrf
            <input type="hidden" name="movimiento_id" value="{{ $datos->id }}">
            <input type="hidden" name="descripcion" value="{{ $datos->descripcion }}">
            <x-ui.panel>
                <div class="ui-tabla-wrap">
                    <table class="ui-tabla ui-tabla--tarjetas">
                        <thead>
                        <tr>
                            <th>Mes</th>
                            <th class="num">Monto</th>
                            @foreach($columnas as $u)
                                <th class="num">% {{ $nombres[$u] }}</th>
                            @endforeach
                        </tr>
                        <tr style="background:#f5f7ff">
                            <td style="font-size:12.5px;color:var(--tenue)"><i class="fa fa-magic"></i> Aplicar a todas</td>
                            <td class="num"><input type="number" step="any" min="0" class="ui-input ui-input--chico" style="text-align:right" placeholder="Monto" aria-label="Monto para todas"
                                                   @change="aplicar('total', $event.target.value)"></td>
                            @foreach($columnas as $u)
                                <td class="num"><input type="number" step="any" min="0" max="100" class="ui-input ui-input--chico" style="text-align:right" placeholder="%" aria-label="% {{ $nombres[$u] }} para todas"
                                                       @change="aplicar('u{{ $u }}', $event.target.value)"></td>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($datoDetalles as $c)
                            @php $f = \Illuminate\Support\Carbon::parse($c->periodo); @endphp
                            <tr>
                                <td class="ui-celda-principal">
                                    <input type="hidden" name="IdDetMov[]" value="{{ $c->id }}">
                                    @foreach([2, 3, 4, 5] as $u)
                                        @unless($columnas->contains($u))
                                            <input type="hidden" name="user{{ $u }}_porcentaje[]" value="">
                                        @endunless
                                    @endforeach
                                    <span class="ui-principal">{{ ucfirst($meses[$f->month - 1]) }} {{ $f->year }}</span>
                                </td>
                                <td data-label="Monto" class="num">
                                    <div class="ui-prefijo"><span>$</span>
                                        <input type="number" name="total[]" data-campo="total" step="any" min="0" required class="ui-input ui-input--chico" style="text-align:right" value="{{ $num($c->total) }}">
                                    </div>
                                </td>
                                @foreach([1, 2, 3, 4, 5] as $u)
                                    @if($columnas->contains($u))
                                        <td data-label="% {{ $nombres[$u] }}" class="num">
                                            <input type="number" name="user{{ $u }}_porcentaje[]" data-campo="u{{ $u }}" step="any" min="0" max="100" @if($u === 1) required @endif
                                                   class="ui-input ui-input--chico" style="text-align:right" value="{{ $num($c->{"user{$u}_porcentaje"}) }}">
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @if($errors->any())
                    <div class="ui-panel-cuerpo"><div class="ui-aviso ui-aviso--error"><span>{{ $errors->first() }}</span></div></div>
                @endif
                <x-slot:pie>
                    <span class="ui-conteo">El reparto de cada cuota no debe superar el 100%.</span>
                    <span class="ui-acciones">
                        <a href="{{ url('movimientodetalles/show/' . $datos->id) }}" class="ui-btn">Cancelar</a>
                        <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-check"></i> Guardar cuotas</button>
                    </span>
                </x-slot:pie>
            </x-ui.panel>
        </form>
    </x-ui.pagina>
</div>
@endsection
