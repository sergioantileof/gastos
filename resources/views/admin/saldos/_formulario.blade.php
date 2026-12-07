{{-- Formulario de saldo (crear y editar). --}}
@php
    $dato = $dato ?? null;
    $esEdicion = (bool) $dato;
    // Instituciones del usuario (antes se listaban las de todos los usuarios).
    $instituciones = \App\Models\Institucione::where('user_id', auth()->id())->orderBy('descripcion')->get(['id', 'descripcion']);
@endphp
<form action="{{ url($esEdicion ? 'saldos/update' : 'saldos/store') }}" method="POST" class="ui-panel-cuerpo" data-ui-form>
    @csrf
    @if($esEdicion)
        <input type="hidden" name="id" value="{{ $dato->id }}">
    @endif
    <div class="ui-filas">
        <x-ui.campo etiqueta="Institución" nombre="institucion_id">
            <x-ui.select nombre="institucion_id" :opciones="$instituciones" :valor="$dato->institucion_id ?? null" required />
        </x-ui.campo>
        <x-ui.campo etiqueta="Fecha" nombre="fecha">
            <input type="date" name="fecha" id="fecha" required class="ui-input @error('fecha') is-error @enderror"
                   value="{{ old('fecha', $dato ? \Illuminate\Support\Carbon::parse($dato->fecha)->format('Y-m-d') : now()->format('Y-m-d')) }}">
        </x-ui.campo>
        <x-ui.campo etiqueta="Saldo" nombre="monto" :ayuda="$esEdicion ? null : 'La diferencia y la variación se calculan contra tu último saldo registrado.'">
            <div class="ui-prefijo">
                <span>$</span>
                <input type="number" name="monto" id="monto" step="any" inputmode="decimal" required autofocus
                       class="ui-input @error('monto') is-error @enderror" value="{{ old('monto', $dato ? (float) $dato->monto : '') }}">
            </div>
        </x-ui.campo>
        <x-ui.campo etiqueta="Descripción" nombre="descripcion">
            <input type="text" name="descripcion" id="descripcion" maxlength="70" required placeholder="Ej.: Cuenta corriente, ahorro…"
                   class="ui-input @error('descripcion') is-error @enderror" value="{{ old('descripcion', $dato->descripcion ?? '') }}">
        </x-ui.campo>
        <x-ui.campo etiqueta="Estado" nombre="estado_id" ancho>
            <x-ui.select-estado :valor="$dato->estado_id ?? 1" :excluir="[2]" />
        </x-ui.campo>
    </div>
    <div class="ui-form-acciones">
        <a href="{{ url('saldos') }}" class="ui-btn">Cancelar</a>
        <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-check"></i> {{ $esEdicion ? 'Guardar cambios' : 'Registrar saldo' }}</button>
    </div>
</form>
