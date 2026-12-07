@php
    $dato = $dato ?? null;
    $esEdicion = (bool) $dato;
    // Solo las categorías y proveedores del usuario (antes se listaban los de todos).
    $categorias = \App\Models\Categoria::where('user_id', auth()->id())->orderBy('descripcion')->get(['id', 'descripcion']);
    $proveedores = \App\Models\Proveedore::where('user_id', auth()->id())->orderBy('descripcion')->get(['id', 'descripcion']);
@endphp
<form action="{{ url($esEdicion ? 'productos/update' : 'productos/store') }}" method="POST" class="ui-panel-cuerpo" data-ui-form>
    @csrf
    @if($esEdicion)
        <input type="hidden" name="id" value="{{ $dato->id }}">
    @endif
    <div class="ui-filas">
        <x-ui.campo etiqueta="Descripción" nombre="descripcion" ancho>
            <input type="text" name="descripcion" id="descripcion" maxlength="70" required autofocus
                   class="ui-input @error('descripcion') is-error @enderror" value="{{ old('descripcion', $dato->descripcion ?? '') }}">
        </x-ui.campo>
        <x-ui.campo etiqueta="Precio" nombre="precio">
            <div class="ui-prefijo">
                <span>$</span>
                <input type="number" name="precio" id="precio" min="0" step="any" inputmode="decimal" required
                       class="ui-input @error('precio') is-error @enderror" value="{{ old('precio', $dato ? (float) $dato->precio : '') }}">
            </div>
        </x-ui.campo>
        <x-ui.campo etiqueta="Categoría" nombre="categoria_id">
            <x-ui.select nombre="categoria_id" :opciones="$categorias" :valor="$dato->categoria_id ?? null" required />
        </x-ui.campo>
        <x-ui.campo etiqueta="Proveedor" nombre="proveedor_id" ancho>
            <x-ui.select nombre="proveedor_id" :opciones="$proveedores" :valor="$dato->proveedor_id ?? null" required />
        </x-ui.campo>
        <x-ui.campo etiqueta="Estado" nombre="estado_id" ancho>
            <x-ui.select-estado :valor="$dato->estado_id ?? 1" />
        </x-ui.campo>
    </div>
    <div class="ui-form-acciones">
        <a href="{{ url('productos') }}" class="ui-btn">Cancelar</a>
        <button type="submit" class="ui-btn ui-btn--primario"><i class="fa fa-check"></i> {{ $esEdicion ? 'Guardar cambios' : 'Guardar producto' }}</button>
    </div>
</form>
