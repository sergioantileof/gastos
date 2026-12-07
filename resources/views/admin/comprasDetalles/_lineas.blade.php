{{--
    Líneas de una compra (crear / copiar). Espera:
      $lineas   colección de detalles existentes (id, producto_id, cantidad, precio)
      $copiar   bool: true = todas las líneas se envían como nuevas (id = 0)
    Envía los mismos campos que antes: id[], producto_id[], cantidad[], precio[], total[].
--}}
@php
    $productos = \App\Models\Producto::where('user_id', auth()->id())->orderBy('descripcion')->get(['id', 'descripcion', 'precio']);
    $iniciales = collect($lineas)->map(fn ($l) => [
        'id' => ($copiar ?? false) ? 0 : (int) $l->id,
        'producto_id' => (string) $l->producto_id,
        'cantidad' => (string) (float) $l->cantidad,
        'precio' => (string) (float) $l->precio,
    ])->values();
    $precios = $productos->mapWithKeys(fn ($p) => [(string) $p->id => (float) $p->precio]);
@endphp

<div x-data="{
        lineas: @js($iniciales),
        precios: @js($precios),
        nueva() { this.lineas.push({ id: 0, producto_id: '', cantidad: '1', precio: '' }); this.$nextTick(() => { const s = this.$root.querySelectorAll('select'); s[s.length - 1]?.focus(); }); },
        elegir(l) { if (l.producto_id && this.precios[l.producto_id] !== undefined) l.precio = String(this.precios[l.producto_id]); },
        subtotal(l) { return (Number(l.cantidad) || 0) * (Number(l.precio) || 0); },
        total() { return this.lineas.filter(l => l.producto_id).reduce((s, l) => s + this.subtotal(l), 0); },
        clp(n) { return new Intl.NumberFormat('es-CL', { style: 'currency', currency: 'CLP', maximumFractionDigits: 0 }).format(n || 0); },
     }" x-init="if (!lineas.length) { nueva(); nueva(); nueva(); }">
    <div class="ui-tabla-wrap">
        <table class="ui-tabla ui-tabla--tarjetas">
            <thead>
            <tr>
                <th style="min-width:240px">Producto</th>
                <th class="num" style="width:120px">Cantidad</th>
                <th class="num" style="width:160px">Precio</th>
                <th class="num" style="width:140px">Subtotal</th>
                <th class="fin" style="width:50px"><span class="sr-only">Quitar</span></th>
            </tr>
            </thead>
            <tbody>
            <template x-for="(l, i) in lineas" :key="i">
                <tr :class="{ atenuada: !l.producto_id }">
                    <td data-label="Producto">
                        <input type="hidden" name="id[]" :value="l.id">
                        <select name="producto_id[]" :id="'cd-producto-' + i" class="ui-input ui-input--chico" x-model="l.producto_id" @change="elegir(l)">
                            <option value="">Elegir producto…</option>
                            @foreach($productos as $p)
                                <option value="{{ $p->id }}">{{ ucwords($p->descripcion) }} — ${{ number_format((float) $p->precio, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                    </td>
                    <td data-label="Cantidad" class="num">
                        <input type="number" name="cantidad[]" :id="'cd-cantidad-' + i" min="0" step="any" inputmode="decimal" class="ui-input ui-input--chico" style="text-align:right" x-model="l.cantidad">
                    </td>
                    <td data-label="Precio" class="num">
                        <div class="ui-prefijo"><span>$</span>
                            <input type="number" name="precio[]" :id="'cd-precio-' + i" min="0" step="any" inputmode="decimal" class="ui-input ui-input--chico" style="text-align:right" x-model="l.precio">
                        </div>
                    </td>
                    <td data-label="Subtotal" class="num">
                        <input type="hidden" name="total[]" :value="subtotal(l)">
                        <strong x-text="clp(subtotal(l))"></strong>
                    </td>
                    <td class="fin">
                        {{-- Solo las líneas nuevas se pueden quitar (el servidor no borra líneas ya guardadas). --}}
                        <button type="button" class="ui-icono" title="Quitar" x-show="!l.id" @click="lineas.splice(i, 1)"><i class="fa fa-trash-o"></i></button>
                    </td>
                </tr>
            </template>
            </tbody>
            <tfoot>
            <tr>
                <td colspan="3">
                    <button type="button" class="ui-btn" @click="nueva()"><i class="fa fa-plus"></i> Agregar producto</button>
                </td>
                <td class="num" style="font-size:18px" x-text="clp(total())"></td>
                <td></td>
            </tr>
            </tfoot>
        </table>
    </div>
    @if($productos->isEmpty())
        <div class="ui-panel-cuerpo">
            <div class="ui-aviso ui-aviso--error">Aún no tienes productos. <a href="{{ url('productos/create') }}" class="ui-link">Crea uno</a> para armar tus compras.</div>
        </div>
    @endif
    @error('producto_id') <div class="ui-panel-cuerpo"><div class="ui-error">{{ $message }}</div></div> @enderror
</div>
