@props(['etiqueta', 'nombre' => null, 'para' => null, 'ayuda' => null, 'nota' => null, 'ancho' => false])
{{-- Campo de formulario: etiqueta + control (slot) + error de validación + ayuda. --}}
<div {{ $attributes->merge(['class' => 'ui-campo' . ($ancho ? ' ui-ancho' : '')]) }}>
    <label for="{{ $para ?? $nombre }}">{{ $etiqueta }} @if($nota)<small>{{ $nota }}</small>@endif</label>
    {{ $slot }}
    @if($nombre)
        @error($nombre)
            <div class="ui-error"><i class="fa fa-exclamation-circle"></i> {{ $message }}</div>
        @enderror
    @endif
    @if($ayuda)
        <div class="ui-ayuda">{{ $ayuda }}</div>
    @endif
</div>
