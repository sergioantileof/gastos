@props(['titulo' => null, 'icono' => null])
<div {{ $attributes->merge(['class' => 'ui-panel']) }}>
    @if($titulo || isset($herramientas))
        <div class="ui-panel-cab">
            @if($titulo)
                <h2>@if($icono)<i class="fa {{ $icono }}"></i>@endif {{ $titulo }}</h2>
            @endif
            @isset($herramientas)
                <div class="ui-acciones">{{ $herramientas }}</div>
            @endisset
        </div>
    @endif
    {{ $slot }}
    @isset($pie)
        <div class="ui-panel-pie">{{ $pie }}</div>
    @endisset
</div>
