@props(['buscar' => 'Buscar…', 'sinResultados' => 'No hay coincidencias con la búsqueda.', 'tarjetas' => true])
{{-- Tabla con búsqueda y orden por columna en el navegador (public/asset/js/app-ui.js). --}}
<div data-ui-tabla>
    <div class="ui-herramientas">
        <div class="ui-buscar">
            <i class="fa fa-search"></i>
            <input type="search" class="ui-input" placeholder="{{ $buscar }}" data-ui-buscar autocomplete="off" aria-label="{{ $buscar }}">
        </div>
        <div class="ui-acciones">
            @isset($filtros){{ $filtros }}@endisset
            <span class="ui-conteo" data-ui-conteo></span>
        </div>
    </div>
    <div class="ui-tabla-wrap">
        {{ $slot }}
    </div>
    <div class="ui-sin-resultados" data-ui-sin-resultados hidden>
        <i class="fa fa-search"></i> {{ $sinResultados }}
    </div>
</div>
