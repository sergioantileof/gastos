@props([
    'categorias',                 // colección con id, descripcion, tipo_gasto_id
    'tipos',                      // colección de tipos (id, descripcion)
    'tipo' => null,               // tipo elegido al cargar
    'valor' => null,              // categoría elegida al cargar
    'nombre' => 'categoria_gasto_id',
    'tipoCampo' => 'tipo_gasto_id', // id del <select> de tipo del que depende
    'vacio' => 'Elegir…',
])
{{--
    Select de categoría que depende del select de tipo de gasto.
    El servidor ya entrega las opciones filtradas (funciona sin JavaScript);
    app-ui.js las vuelve a armar al cambiar el tipo y, si se elige primero
    la categoría, completa el tipo.
--}}
@php
    $tipoActual = old($tipoCampo, $tipo);
    $actual = old($nombre, $valor);
    $grupos = \App\Support\CategoriasPorTipo::grupos($tipos, $categorias, $tipoActual ?? '');
@endphp
<select name="{{ $nombre }}" id="{{ $nombre }}"
        data-ui-categorias="{{ json_encode(\App\Support\CategoriasPorTipo::json($categorias)) }}"
        data-ui-tipo="{{ $tipoCampo }}" data-ui-vacio="{{ $vacio }}"
        {{ $attributes->merge(['class' => 'ui-input' . ($errors->has($nombre) ? ' is-error' : '')]) }}>
    <option value="">{{ $vacio }}</option>
    @include('admin.partials.opciones-categoria', ['grupos' => $grupos, 'seleccionada' => $actual])
</select>
