{{-- Formulario de ingreso (crear y editar). Requiere $tipoIngresos, $proveedores y opcionalmente $dato. --}}
@php
    $dato = $dato ?? null;
    $esEdicion = (bool) $dato;
    $mes = old('periodo_inicio', $dato ? \Illuminate\Support\Carbon::parse($dato->periodo_inicio)->format('Y-m') : now()->format('Y-m'));
    $mes = preg_match('/^\d{4}-\d{2}/', (string) $mes) ? substr($mes, 0, 7) : $mes;
@endphp
<form action="{{ url($esEdicion ? 'ingresos/update' : 'ingresos/store') }}" method="POST" class="ui-panel-cuerpo" data-ui-form
      x-data="{ total: @js((string) old('total', $dato ? (float) $dato->total : '')), plazo: @js((string) old('plazo', '1')) }">
    @csrf
    @if($esEdicion)
        <input type="hidden" name="id" value="{{ $dato->id }}">
    @endif

    <div class="ui-filas">
        <x-ui.campo etiqueta="Descripción" nombre="descripcion" ancho>
            <input type="text" name="descripcion" id="descripcion" maxlength="70" required autofocus placeholder="Ej.: Sueldo, arriendo depto, honorarios…"
                   class="ui-input @error('descripcion') is-error @enderror" value="{{ old('descripcion', $dato->descripcion ?? '') }}">
        </x-ui.campo>

        <x-ui.campo etiqueta="Monto mensual" nombre="total">
            <div class="ui-prefijo">
                <span>$</span>
                <input type="number" name="total" id="total" min="0" step="any" inputmode="decimal" required x-model="total"
                       class="ui-input @error('total') is-error @enderror" value="{{ old('total', $dato ? (float) $dato->total : '') }}">
            </div>
        </x-ui.campo>

        <x-ui.campo etiqueta="{{ $esEdicion ? 'Mes' : 'Primer mes' }}" nombre="periodo_inicio">
            <input type="month" name="periodo_inicio" id="periodo_inicio" required placeholder="AAAA-MM"
                   class="ui-input @error('periodo_inicio') is-error @enderror" value="{{ $mes }}">
        </x-ui.campo>

        @unless($esEdicion)
            <x-ui.campo etiqueta="Meses a registrar" nombre="plazo" nota="0 = 24 meses" ancho>
                <input type="number" name="plazo" id="plazo" min="0" max="120" step="1" required x-model="plazo"
                       class="ui-input @error('plazo') is-error @enderror" value="{{ old('plazo', '1') }}" style="max-width:200px">
                <div class="ui-ayuda" x-show="Number(total) > 0" x-cloak>
                    Se registrarán <strong x-text="Number(plazo) === 0 ? 24 : (Number(plazo) || 0)"></strong> meses de
                    <strong x-text="new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', maximumFractionDigits: 0 }).format(Number(total) || 0)"></strong>.
                </div>
            </x-ui.campo>
        @endunless

        <x-ui.campo etiqueta="Tipo de ingreso" nombre="tipo_ingreso_id">
            <x-ui.select nombre="tipo_ingreso_id" :opciones="$tipoIngresos" :valor="$dato->tipo_ingreso_id ?? null" required />
        </x-ui.campo>

        <x-ui.campo etiqueta="Pagador" nombre="proveedor_id" nota="(proveedor)">
            <x-ui.select nombre="proveedor_id" :opciones="$proveedores" :valor="$dato->proveedor_id ?? null" required />
        </x-ui.campo>

        <x-ui.campo etiqueta="Estado" nombre="estado_id" ancho>
            <x-ui.select-estado :valor="$dato->estado_id ?? 1" :excluir="[2]" />
        </x-ui.campo>
    </div>

    <div class="ui-form-acciones">
        <a href="{{ url('ingresos') }}" class="ui-btn">Cancelar</a>
        <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-check"></i> {{ $esEdicion ? 'Guardar cambios' : 'Registrar ingreso' }}</button>
    </div>
</form>
