@props(['titulo', 'subtitulo' => null, 'volver' => null, 'volverTexto' => 'Volver'])
{{-- Página estándar: avisos de sesión, encabezado con acciones y contenido. --}}
<div {{ $attributes->merge(['class' => 'ui']) }}>
    @if(Session::has('mensaje'))
        <div class="ui-aviso ui-aviso--ok" role="status" data-ui-aviso>
            <span><i class="fa fa-check-circle"></i>&nbsp; {{ Session::get('mensaje') }}</span>
            <button type="button" data-ui-cerrar aria-label="Cerrar">&times;</button>
        </div>
    @endif
    @if(Session::has('mensajeErr'))
        <div class="ui-aviso ui-aviso--error" role="alert">
            <span><i class="fa fa-exclamation-circle"></i>&nbsp; {{ Session::get('mensajeErr') }}</span>
        </div>
    @endif

    <div class="ui-top">
        <div>
            @if($volver)
                <a href="{{ $volver }}" class="ui-volver"><i class="fa fa-arrow-left"></i> {{ $volverTexto }}</a>
            @endif
            <h1 class="ui-titulo">{{ $titulo }}</h1>
            @if($subtitulo)
                <p class="ui-sub">{{ $subtitulo }}</p>
            @endif
        </div>
        @isset($acciones)
            <div class="ui-acciones">{{ $acciones }}</div>
        @endisset
    </div>

    {{ $slot }}
</div>
