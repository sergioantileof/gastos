@props(['nombre', 'opciones', 'valor' => null, 'vacio' => 'Elegir…', 'etiquetaCampo' => 'descripcion'])
{{-- Lista desplegable a partir de una colección con id + descripcion. --}}
@php $actual = old($nombre, $valor); @endphp
<select name="{{ $nombre }}" id="{{ $nombre }}" {{ $attributes->merge(['class' => 'ui-input' . ($errors->has($nombre) ? ' is-error' : '')]) }}>
    <option value="">{{ $vacio }}</option>
    @foreach($opciones as $op)
        <option value="{{ $op->id }}" @selected((string) $actual === (string) $op->id)>{{ ucwords($op->{$etiquetaCampo}) }}</option>
    @endforeach
</select>
